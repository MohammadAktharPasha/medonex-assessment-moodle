<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace quizaccess_medonexflags\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use quizaccess_medonexflags\helper;

/**
 * Privacy API: export and delete a student's flags and snapshots.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
        \core_privacy\local\metadata\provider,
        \core_privacy\local\request\plugin\provider,
        \core_privacy\local\request\core_userlist_provider {

    /**
     * Describe stored data.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('quizaccess_medonexflags_ev', [
            'userid' => 'privacy:metadata:ev:userid',
            'attemptid' => 'privacy:metadata:ev:attemptid',
            'flagtype' => 'privacy:metadata:ev:flagtype',
            'duration' => 'privacy:metadata:ev:duration',
            'timecreated' => 'privacy:metadata:ev:timecreated',
        ], 'privacy:metadata:ev');
        $collection->add_database_table('quizaccess_medonexflags_rv', [
            'reviewerid' => 'privacy:metadata:rv:reviewerid',
            'note' => 'privacy:metadata:rv:note',
            'timereviewed' => 'privacy:metadata:rv:timereviewed',
        ], 'privacy:metadata:rv');
        $collection->add_subsystem_link('core_files', [], 'privacy:metadata:files');
        return $collection;
    }

    /**
     * Quiz contexts holding this user's flags.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $sql = "SELECT ctx.id
                  FROM {quizaccess_medonexflags_ev} ev
                  JOIN {course_modules} cm ON cm.instance = ev.quizid
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'quiz'
                  JOIN {context} ctx ON ctx.instanceid = cm.id AND ctx.contextlevel = :ctxlevel
                 WHERE ev.userid = :userid";
        $list = new contextlist();
        $list->add_from_sql($sql, ['ctxlevel' => CONTEXT_MODULE, 'userid' => $userid]);
        return $list;
    }

    /**
     * Users with flags in a context.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if (!$context instanceof \context_module) {
            return;
        }
        $sql = "SELECT ev.userid
                  FROM {quizaccess_medonexflags_ev} ev
                  JOIN {course_modules} cm ON cm.instance = ev.quizid
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'quiz'
                 WHERE cm.id = :cmid";
        $userlist->add_from_sql('userid', $sql, ['cmid' => $context->instanceid]);
    }

    /**
     * Export a user's flags and snapshots.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof \context_module) {
                continue;
            }
            $cm = get_coursemodule_from_id('quiz', $context->instanceid);
            if (!$cm) {
                continue;
            }
            $events = $DB->get_records('quizaccess_medonexflags_ev', ['quizid' => $cm->instance, 'userid' => $userid],
                'timecreated');
            $data = [];
            $path = [get_string('pluginname', 'quizaccess_medonexflags')];
            foreach ($events as $e) {
                $data[] = (object)[
                    'attemptid' => $e->attemptid,
                    'flag' => get_string('flag_' . $e->flagtype, 'quizaccess_medonexflags'),
                    'duration' => $e->duration,
                    'time' => transform::datetime($e->timecreated),
                ];
                writer::with_context($context)->export_area_files($path, 'quizaccess_medonexflags',
                    helper::FILEAREA, $e->id);
            }
            if ($data) {
                writer::with_context($context)->export_data($path, (object)['flags' => $data]);
            }
        }
    }

    /**
     * Delete everything in a quiz context.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;
        if (!$context instanceof \context_module) {
            return;
        }
        $cm = get_coursemodule_from_id('quiz', $context->instanceid);
        if (!$cm) {
            return;
        }
        helper::delete_events('quizid = ?', [$cm->instance]);
        $DB->delete_records_select('quizaccess_medonexflags_rv',
            'attemptid IN (SELECT id FROM {quiz_attempts} WHERE quiz = ?)', [$cm->instance]);
    }

    /**
     * Delete one user's data in the given contexts.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            self::delete_for_users($context, [$userid]);
        }
    }

    /**
     * Delete several users' data in one context.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        self::delete_for_users($userlist->get_context(), $userlist->get_userids());
    }

    /**
     * Shared delete.
     *
     * @param \context $context
     * @param int[] $userids
     */
    protected static function delete_for_users(\context $context, array $userids) {
        global $DB;
        if (!$context instanceof \context_module || !$userids) {
            return;
        }
        $cm = get_coursemodule_from_id('quiz', $context->instanceid);
        if (!$cm) {
            return;
        }
        [$insql, $params] = $DB->get_in_or_equal($userids);
        helper::delete_events("quizid = ? AND userid $insql", array_merge([$cm->instance], $params));
    }
}
