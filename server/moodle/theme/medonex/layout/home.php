<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Home layout for Dashboard and Site home.
 *
 * Signed-in users get the Medonex pages: Site home shows their enrolled
 * courses; Dashboard shows their own results, analytics and deadlines. It is placed before Moodle's own page content, which is then
 * hidden, so the Calendar/Timeline blocks no longer show there.
 * Guests and logged-out visitors get Boost's normal page.
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Visitors who are not logged in go straight to the login page from Site home.
if (!isloggedin() && $PAGE->pagelayout === 'frontpage') {
    redirect(get_login_url());
}

$showhome = isloggedin() && !isguestuser();

// Render Boost's normal drawers layout into a buffer.
ob_start();
require($CFG->dirroot . '/theme/boost/layout/drawers.php');
$html = ob_get_clean();

if ($showhome) {
    // Mark the page so home.scss can hide Moodle's own header and content.
    $html = preg_replace('/(<body\b[^>]*\bclass=")/', '$1medonex-home ', $html, 1);

    $homehtml = $OUTPUT->render_from_template('theme_medonex/home',
        (new \theme_medonex\output\home($PAGE->pagelayout === 'mydashboard' ? 'dashboard' : 'home'))
            ->export_for_template($OUTPUT));
    $marker = '<div id="page-content"';
    $pos = strpos($html, $marker);
    if ($pos !== false) {
        $html = substr($html, 0, $pos) . $homehtml . substr($html, $pos);
    }
}

echo $html;
