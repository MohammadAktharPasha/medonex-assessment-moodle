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

namespace quizaccess_medonexflags\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use quizaccess_medonexflags\helper;

/**
 * Record one flagged behaviour for the current user's in-progress attempt.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class log_event extends external_api {

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'attemptid' => new external_value(PARAM_INT, 'Quiz attempt id'),
            'flagtype' => new external_value(PARAM_ALPHA, 'lookaway|noface|multiface|camerastopped'),
            'page' => new external_value(PARAM_INT, 'Quiz page (-1 = summary page)', VALUE_DEFAULT, 0),
            'duration' => new external_value(PARAM_INT, 'Seconds so far', VALUE_DEFAULT, 0),
            'image' => new external_value(PARAM_RAW, 'JPEG data URL or base64, may be empty', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Store the event and its snapshot.
     *
     * @param int $attemptid
     * @param string $flagtype
     * @param int $page
     * @param int $duration
     * @param string $image
     * @return array
     */
    public static function execute(int $attemptid, string $flagtype, int $page = 0, int $duration = 0,
            string $image = ''): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), compact('attemptid', 'flagtype', 'page',
            'duration', 'image'));

        $attempt = $DB->get_record('quiz_attempts', ['id' => $params['attemptid']], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('quiz', $attempt->quiz, 0, false, MUST_EXIST);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);

        if ($attempt->userid != $USER->id) {
            throw new \moodle_exception('notyourattempt', 'quiz');
        }
        if ($attempt->state !== 'inprogress') {
            return ['eventid' => 0, 'status' => 'attemptclosed'];
        }
        if (!helper::get_quiz_settings($attempt->quiz)) {
            return ['eventid' => 0, 'status' => 'disabled'];
        }
        if (!in_array($params['flagtype'], helper::flag_types(), true)) {
            throw new \invalid_parameter_exception('Unknown flag type');
        }

        // Limits: per-attempt cap and per-type cool-down, enforced on the server too.
        $count = $DB->count_records('quizaccess_medonexflags_ev', ['attemptid' => $attempt->id]);
        if ($count >= helper::MAX_EVENTS_PER_ATTEMPT) {
            return ['eventid' => 0, 'status' => 'limit'];
        }
        $now = time();
        $recent = $DB->record_exists_select('quizaccess_medonexflags_ev',
            'attemptid = ? AND flagtype = ? AND timecreated > ?',
            [$attempt->id, $params['flagtype'], $now - helper::COOLDOWN_SECONDS + 2]);
        if ($recent) {
            return ['eventid' => 0, 'status' => 'cooldown'];
        }

        // Decode and sanity-check the snapshot (JPEG only, size-limited).
        $jpeg = null;
        if ($params['image'] !== '') {
            $b64 = preg_replace('#^data:image/jpeg;base64,#', '', $params['image']);
            $bin = base64_decode($b64, true);
            if ($bin !== false && strlen($bin) <= helper::MAX_IMAGE_BYTES && strncmp($bin, "\xFF\xD8\xFF", 3) === 0) {
                $jpeg = $bin;
            }
        }

        $eventid = $DB->insert_record('quizaccess_medonexflags_ev', (object)[
            'quizid' => $attempt->quiz,
            'attemptid' => $attempt->id,
            'userid' => $USER->id,
            'flagtype' => $params['flagtype'],
            'page' => max(-1, $params['page']),
            'duration' => max(0, min($params['duration'], 86400)),
            'hasimage' => $jpeg !== null ? 1 : 0,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);

        if ($jpeg !== null) {
            get_file_storage()->create_file_from_string([
                'contextid' => $context->id,
                'component' => 'quizaccess_medonexflags',
                'filearea' => helper::FILEAREA,
                'itemid' => $eventid,
                'filepath' => '/',
                'filename' => 'snapshot.jpg',
                'userid' => $USER->id,
            ], $jpeg);
        }

        return ['eventid' => (int)$eventid, 'status' => 'ok'];
    }

    /**
     * Return structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'eventid' => new external_value(PARAM_INT, 'New event id, 0 if not stored'),
            'status' => new external_value(PARAM_ALPHA, 'ok|cooldown|limit|disabled|attemptclosed'),
        ]);
    }
}
