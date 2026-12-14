<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Event observers: recalculate results whenever an attempt is submitted or regraded.
 *
 * Observers are not "internal", so they run only after the quiz has committed the
 * attempt to the database.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [
    [
        'eventname' => '\mod_quiz\event\attempt_submitted',
        'callback' => '\local_medonex_report\observer::attempt_changed',
        'internal' => false,
    ],
    [
        'eventname' => '\mod_quiz\event\attempt_regraded',
        'callback' => '\local_medonex_report\observer::attempt_changed',
        'internal' => false,
    ],
    [
        'eventname' => '\mod_quiz\event\attempt_manual_grading_completed',
        'callback' => '\local_medonex_report\observer::attempt_changed',
        'internal' => false,
    ],
    [
        'eventname' => '\mod_quiz\event\attempt_deleted',
        'callback' => '\local_medonex_report\observer::attempt_deleted',
        'internal' => false,
    ],
];
