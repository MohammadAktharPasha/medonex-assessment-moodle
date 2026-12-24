<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace theme_medonex\hook;

/**
 * Keeps candidates out of staff-only pages: Kopere Dashboard and the
 * course catalogue / search.
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class kopere_guard {
    /**
     * Redirect candidates away from staff-only pages.
     *
     * @param \core\hook\output\before_http_headers $hook
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;

        if (during_initial_install() || !isloggedin() || CLI_SCRIPT || AJAX_SCRIPT) {
            return;
        }
        $path = $PAGE->has_set_url() ? $PAGE->url->get_path() : ($_SERVER['SCRIPT_NAME'] ?? '');
        $context = \context_system::instance();

        // Kopere Dashboard: admins and people with its view permission only.
        if (strpos($path, '/local/kopere_dashboard') !== false) {
            if (is_siteadmin() || has_capability('local/kopere_dashboard:view', $context)) {
                return;
            }
            redirect(new \moodle_url('/my/'));
        }

        // Course catalogue and course search: staff only. Candidates see just
        // the courses they are enrolled in (Home and My courses). Direct
        // self-enrolment links keep working because they do not use these pages.
        if (preg_match('~/course/(index|search|index_category)\.php$~', $path)) {
            if (self::is_staff($context)) {
                return;
            }
            redirect(new \moodle_url('/'));
        }
    }

    /**
     * Staff are site admins, course creators/managers, or anyone who can edit a course.
     *
     * @param \context $context system context
     * @return bool
     */
    protected static function is_staff(\context $context): bool {
        if (is_siteadmin() || has_any_capability(['moodle/course:create', 'moodle/category:manage',
                'moodle/site:config'], $context)) {
            return true;
        }
        if (isguestuser()) {
            return false;
        }
        return !empty(get_user_capability_course('moodle/course:update', null, true, '', '', 1));
    }
}
