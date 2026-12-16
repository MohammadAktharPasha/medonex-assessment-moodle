<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report;

/**
 * Event observers.
 *
 * A problem here must never stop a candidate's submission, so every error is
 * caught and only logged. The admin "Recalculate" button can fill in any gaps.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {

    /**
     * An attempt was submitted, regraded or manually graded: (re)calculate its result.
     *
     * @param \core\event\base $event
     */
    public static function attempt_changed(\core\event\base $event): void {
        try {
            calculator::calculate((int) $event->objectid);
        } catch (\Throwable $e) {
            debugging('local_medonex_report: could not calculate attempt ' . $event->objectid . ': ' .
                    $e->getMessage(), DEBUG_NORMAL);
        }
    }

    /**
     * An attempt was deleted: remove its stored result.
     *
     * @param \core\event\base $event
     */
    public static function attempt_deleted(\core\event\base $event): void {
        try {
            calculator::delete_for_attempt((int) $event->objectid);
        } catch (\Throwable $e) {
            debugging('local_medonex_report: could not delete result for attempt ' . $event->objectid . ': ' .
                    $e->getMessage(), DEBUG_NORMAL);
        }
    }
}
