<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Medonex theme (child of Boost).
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'theme_medonex';
$plugin->version   = 2026122302;
$plugin->requires  = 2024100100;
$plugin->maturity  = MATURITY_ALPHA;
$plugin->release   = '0.1';
$plugin->dependencies = ['theme_boost' => 2024100100];
