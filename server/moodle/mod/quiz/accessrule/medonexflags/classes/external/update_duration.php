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

/**
 * Update how long a flagged behaviour lasted (sent when it ends).
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class update_duration extends external_api {

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'eventid' => new external_value(PARAM_INT, 'Event id'),
            'duration' => new external_value(PARAM_INT, 'Total seconds the behaviour lasted'),
        ]);
    }

    /**
     * Update the duration of the current user's own event.
     *
     * @param int $eventid
     * @param int $duration
     * @return array
     */
    public static function execute(int $eventid, int $duration): array {
        global $DB, $USER;
        $params = self::validate_parameters(self::execute_parameters(), compact('eventid', 'duration'));

        $event = $DB->get_record('quizaccess_medonexflags_ev', ['id' => $params['eventid']], '*', MUST_EXIST);
        $cm = get_coursemodule_from_instance('quiz', $event->quizid, 0, false, MUST_EXIST);
        self::validate_context(\context_module::instance($cm->id));
        if ($event->userid != $USER->id) {
            throw new \moodle_exception('notyourattempt', 'quiz');
        }
        // The duration can only grow, and cannot exceed the time since the event started (+ the threshold).
        $max = time() - $event->timecreated + 60;
        $new = max((int)$event->duration, min($params['duration'], $max));
        $DB->set_field('quizaccess_medonexflags_ev', 'duration', $new, ['id' => $event->id]);
        $DB->set_field('quizaccess_medonexflags_ev', 'timemodified', time(), ['id' => $event->id]);
        return ['success' => true];
    }

    /**
     * Return structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'success' => new external_value(PARAM_BOOL, 'Updated'),
        ]);
    }
}
