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

/**
 * Web services (AJAX) for quizaccess_medonexflags.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'quizaccess_medonexflags_log_event' => [
        'classname' => 'quizaccess_medonexflags\external\log_event',
        'description' => 'Record a flagged behaviour (with an optional webcam snapshot) for the current user\'s quiz attempt.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'quizaccess_medonexflags_update_duration' => [
        'classname' => 'quizaccess_medonexflags\external\update_duration',
        'description' => 'Update how long a flagged behaviour lasted.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
];
