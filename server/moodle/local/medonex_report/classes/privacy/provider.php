<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy API: describes, exports and deletes candidates' stored results.
 *
 * Results are stored against the quiz (course module) context.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
        \core_privacy\local\metadata\provider,
        \core_privacy\local\request\plugin\provider,
        \core_privacy\local\request\core_userlist_provider {

    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_medonex_result', [
            'userid' => 'privacy:metadata:local_medonex_result:userid',
            'scorepct' => 'privacy:metadata:local_medonex_result:scorepct',
            'outcome' => 'privacy:metadata:local_medonex_result:outcome',
            'agency' => 'privacy:metadata:local_medonex_result:agency',
            'certcode' => 'privacy:metadata:local_medonex_result:certcode',
            'timefinish' => 'privacy:metadata:local_medonex_result:timefinish',
        ], 'privacy:metadata:local_medonex_result');
        $collection->add_database_table('local_medonex_result_q', [
            'response' => 'privacy:metadata:local_medonex_result_q:response',
            'status' => 'privacy:metadata:local_medonex_result_q:status',
        ], 'privacy:metadata:local_medonex_result_q');
        return $collection;
    }

    public static function get_contexts_for_userid(int $userid): contextlist {
        $sql = "SELECT ctx.id
                  FROM {local_medonex_result} r
                  JOIN {context} ctx ON ctx.instanceid = r.cmid AND ctx.contextlevel = :level
                 WHERE r.userid = :userid";
        $contextlist = new contextlist();
        $contextlist->add_from_sql($sql, ['level' => CONTEXT_MODULE, 'userid' => $userid]);
        return $contextlist;
    }

    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if ($context->contextlevel != CONTEXT_MODULE) {
            return;
        }
        $userlist->add_from_sql('userid', "SELECT userid FROM {local_medonex_result} WHERE cmid = :cmid",
                ['cmid' => $context->instanceid]);
    }

    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel != CONTEXT_MODULE) {
                continue;
            }
            $results = $DB->get_records('local_medonex_result', ['cmid' => $context->instanceid, 'userid' => $userid]);
            foreach ($results as $r) {
                $r->questions = array_values($DB->get_records('local_medonex_result_q', ['resultid' => $r->id],
                        'slot', 'slot, idnumber, categoryname, skillarea, proficiencylevel, status, mark, maxmark, response'));
                $r->groups = array_values($DB->get_records('local_medonex_result_grp', ['resultid' => $r->id],
                        'sortorder', 'id, grouptype, groupname, numquestions, numcorrect, pct, band'));
                writer::with_context($context)->export_data(
                        [get_string('pluginname', 'local_medonex_report'), 'attempt-' . $r->attemptnumber], $r);
            }
        }
    }

    public static function delete_data_for_all_users_in_context(\context $context) {
        if ($context->contextlevel == CONTEXT_MODULE) {
            self::delete_where('cmid = :cmid', ['cmid' => $context->instanceid]);
        }
    }

    public static function delete_data_for_user(approved_contextlist $contextlist) {
        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel == CONTEXT_MODULE) {
                self::delete_where('cmid = :cmid AND userid = :userid',
                        ['cmid' => $context->instanceid, 'userid' => $userid]);
            }
        }
    }

    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;
        $context = $userlist->get_context();
        if ($context->contextlevel != CONTEXT_MODULE || !$userlist->get_userids()) {
            return;
        }
        [$insql, $params] = $DB->get_in_or_equal($userlist->get_userids(), SQL_PARAMS_NAMED);
        $params['cmid'] = $context->instanceid;
        self::delete_where("cmid = :cmid AND userid $insql", $params);
    }

    /**
     * Delete results (and their question and group rows) matching a condition.
     *
     * @param string $where
     * @param array $params
     */
    protected static function delete_where(string $where, array $params): void {
        global $DB;
        $ids = $DB->get_fieldset_select('local_medonex_result', 'id', $where, $params);
        if (!$ids) {
            return;
        }
        [$insql, $inparams] = $DB->get_in_or_equal($ids);
        $DB->delete_records_select('local_medonex_result_q', "resultid $insql", $inparams);
        $DB->delete_records_select('local_medonex_result_grp', "resultid $insql", $inparams);
        $DB->delete_records_select('local_medonex_result', "id $insql", $inparams);
    }
}
