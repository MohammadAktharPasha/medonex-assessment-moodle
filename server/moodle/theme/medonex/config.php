<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Medonex theme config. Inherits everything from Boost; only the
 * Dashboard and Site home layouts use the Medonex home page.
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/theme/boost/lib.php');
require_once(__DIR__ . '/lib.php');

// Re-use Boost's layout list, then point the two home pages at our layout.
$boostlayouts = (function() {
    global $CFG;
    $THEME = new stdClass();
    require($CFG->dirroot . '/theme/boost/config.php');
    return $THEME->layouts;
})();
$boostlayouts['mydashboard']['file'] = 'home.php';
$boostlayouts['frontpage']['file'] = 'home.php';

$THEME->name = 'medonex';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->usefallback = true;
$THEME->layouts = $boostlayouts;
$THEME->scss = function($theme) {
    return theme_boost_get_main_scss_content($theme);
};
$THEME->prescsscallback = 'theme_medonex_get_pre_scss';
$THEME->extrascsscallback = 'theme_medonex_get_extra_scss';
$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->activityheaderconfig = ['notitle' => true];
