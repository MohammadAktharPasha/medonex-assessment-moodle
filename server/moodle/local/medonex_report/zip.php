<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Admin: download the reports of every result (or one exam) as a ZIP file.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');

$quizid = optional_param('quizid', 0, PARAM_INT);
$full = optional_param('full', 0, PARAM_BOOL);

require_login(null, false);
require_capability('local/medonex_report:viewall', context_system::instance());
require_sesskey();

core_php_time_limit::raise(600);
raise_memory_limit(MEMORY_EXTRA);
\core\session\manager::write_close();

$ids = $DB->get_fieldset_select('local_medonex_result', 'id', $quizid ? 'quizid = :quizid' : '1 = 1',
        ['quizid' => $quizid]);
if (!$ids) {
    redirect(new moodle_url('/local/medonex_report/index.php', ['quizid' => $quizid]),
            get_string('noresults', 'local_medonex_report'));
}

$dir = make_request_directory();
$files = [];
foreach ($ids as $id) {
    [$content, $filename] = \local_medonex_report\pdf\report::generate((int) $id, (bool) $full);
    // Keep names unique if a candidate has several attempts on the same day.
    $filename = preg_replace('/\.pdf$/', '-' . $id . '.pdf', $filename);
    file_put_contents($dir . '/' . $filename, $content);
    $files[$filename] = $dir . '/' . $filename;
}

$zipname = 'Medonex-' . ($full ? 'Full-' : '') . 'Reports-' . date('Y-m-d') . '.zip';
$zippath = $dir . '/' . $zipname;
$packer = get_file_packer('application/zip');
$packer->archive_to_pathname($files, $zippath);
send_temp_file($zippath, $zipname);
