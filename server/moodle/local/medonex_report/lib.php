<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Library callbacks.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Add a "My results" link to the user's own profile page.
 *
 * @param \core_user\output\myprofile\tree $tree
 * @param stdClass $user
 * @param bool $iscurrentuser
 * @param stdClass|null $course
 */
function local_medonex_report_myprofile_navigation(\core_user\output\myprofile\tree $tree, $user, $iscurrentuser, $course) {
    if (!$iscurrentuser || isguestuser($user)
            || !has_capability('local/medonex_report:viewown', context_system::instance())) {
        return;
    }
    $node = new \core_user\output\myprofile\node('miscellaneous', 'local_medonex_report_myresults',
            get_string('myresults', 'local_medonex_report'), null, new moodle_url('/local/medonex_report/my.php'));
    $tree->add_node($node);
}
