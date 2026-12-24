<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Download one competency report PDF.
 *
 * - Admins / managers (viewall): any candidate, candidate or full version.
 * - Candidates (viewown): only their own result, and only the candidate version.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/filelib.php');

$id = required_param('id', PARAM_INT);
$full = optional_param('full', 0, PARAM_BOOL);

require_login(null, false);
$syscontext = context_system::instance();
$result = $DB->get_record('local_medonex_result', ['id' => $id], '*', MUST_EXIST);

if (!has_capability('local/medonex_report:viewall', $syscontext)) {
    if ((int) $result->userid !== (int) $USER->id || $full) {
        throw new required_capability_exception($syscontext, 'local/medonex_report:viewall', 'nopermissions', '');
    }
    require_capability('local/medonex_report:viewown', $syscontext);
}

\core\session\manager::write_close();
[$content, $filename] = \local_medonex_report\pdf\report::generate($result->id, (bool) $full);
send_file($content, $filename, 0, 0, true, true, 'application/pdf');
