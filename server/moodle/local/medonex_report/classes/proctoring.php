<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report;

/**
 * Proctoring summary for one attempt, read from the two proctoring plugins.
 *
 * - Kopere Proctoring (local_kopere_proctoring): honesty statement, fullscreen exits,
 *   tab/app switches, blocked / unlocked.
 * - Webcam identity validation (quizaccess_proctoring): number of snapshots taken.
 *   Its log table stores the course module id in the column called "quizid".
 *
 * Read-only. If a plugin is missing, its part is simply left out.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class proctoring {

    /**
     * Summary for a stored result.
     *
     * @param \stdClass $result local_medonex_result row
     * @return \stdClass with kopere (bool), contract, fullscreenexits, focuslosses, blocked, blockedreason,
     *         unlocked, webcam (bool), snapshots
     */
    public static function summary(\stdClass $result): \stdClass {
        global $DB;
        $dbman = $DB->get_manager();

        $s = (object) [
            'kopere' => false, 'contract' => null, 'fullscreenexits' => 0, 'focuslosses' => 0,
            'blocked' => false, 'blockedreason' => '', 'unlocked' => false,
            'webcam' => false, 'snapshots' => 0,
        ];

        if ($dbman->table_exists('local_kopere_proctoring_att')) {
            $enabled = get_config('local_kopere_proctoring', 'kopere_proctoring_enabled_' . $result->cmid);
            $att = $DB->get_record('local_kopere_proctoring_att', ['attemptid' => $result->attemptid], '*', IGNORE_MULTIPLE);
            if ($enabled || $att) {
                $s->kopere = true;
                if ($att) {
                    $s->contract = (bool) $att->contract;
                    $s->fullscreenexits = (int) $att->fullscreencount;
                    $s->focuslosses = (int) $att->focuscount;
                    $s->blocked = (bool) $att->blocked || !empty($att->blockedreason);
                    $s->blockedreason = (string) $att->blockedreason;
                    $s->unlocked = $s->blocked && (bool) $att->accessgranted;
                }
            }
        }

        if ($dbman->table_exists('quizaccess_proctoring')) {
            $s->webcam = (bool) $DB->get_field('quizaccess_proctoring', 'proctoringrequired',
                    ['quizid' => $result->quizid], IGNORE_MULTIPLE);
            if ($dbman->table_exists('quizaccess_proctoring_logs')) {
                $s->snapshots = $DB->count_records_select('quizaccess_proctoring_logs',
                        'quizid = :cmid AND userid = :userid AND timemodified BETWEEN :from AND :to',
                        ['cmid' => $result->cmid, 'userid' => $result->userid,
                         'from' => $result->timestart - 60, 'to' => $result->timefinish + 60]);
                if ($s->snapshots) {
                    $s->webcam = true;
                }
            }
        }
        return $s;
    }
}
