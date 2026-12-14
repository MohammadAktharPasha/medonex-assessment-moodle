<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Admin settings and the results report page.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig || has_capability('local/medonex_report:viewall', context_system::instance())) {
    // Site administration > Reports > Medonex results.
    $ADMIN->add('reports', new admin_externalpage(
        'local_medonex_report',
        get_string('resultsreport', 'local_medonex_report'),
        new moodle_url('/local/medonex_report/index.php'),
        'local/medonex_report:viewall'
    ));
}

if ($hassiteconfig) {
    // Site administration > Plugins > Local plugins > Medonex competency report.
    $settings = new admin_settingpage('local_medonex_report_settings', get_string('pluginname', 'local_medonex_report'));

    $settings->add(new admin_setting_heading('local_medonex_report/bands',
        get_string('bands', 'local_medonex_report'), get_string('bands_desc', 'local_medonex_report')));

    $settings->add(new admin_setting_configtext('local_medonex_report/band_proficient',
        get_string('band_proficient', 'local_medonex_report'), '', 90, PARAM_FLOAT));
    $settings->add(new admin_setting_configtext('local_medonex_report/band_competent',
        get_string('band_competent', 'local_medonex_report'), '', 80, PARAM_FLOAT));
    $settings->add(new admin_setting_configtext('local_medonex_report/band_needsreview',
        get_string('band_needsreview', 'local_medonex_report'), '', 60, PARAM_FLOAT));

    $ADMIN->add('localplugins', $settings);
}
