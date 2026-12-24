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
 * Site admin settings for quizaccess_medonexflags.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings->add(new admin_setting_configtext('quizaccess_medonexflags/retentiondays',
        get_string('retentiondays', 'quizaccess_medonexflags'),
        get_string('retentiondays_desc', 'quizaccess_medonexflags'), 90, PARAM_INT));

    $settings->add(new admin_setting_configselect('quizaccess_medonexflags/defaultsensitivity',
        get_string('defaultsensitivity', 'quizaccess_medonexflags'),
        get_string('defaultsensitivity_desc', 'quizaccess_medonexflags'), 'medium',
        \quizaccess_medonexflags\helper::sensitivity_options()));
}
