<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Medonex theme SCSS callbacks.
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Variables that go before Boost's SCSS: colours, font, sizes, spacing.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_medonex_get_pre_scss($theme) {
    return file_get_contents(__DIR__ . '/scss/pre.scss');
}

/**
 * Rules that go after Boost's SCSS: layout, sidebar, home page.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_medonex_get_extra_scss($theme) {
    return file_get_contents(__DIR__ . '/scss/post.scss') . "\n" .
        file_get_contents(__DIR__ . '/scss/home.scss');
}
