<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Medonex results: list of every calculated attempt.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_medonex_report\calculator;
use local_medonex_report\output\helper;

$quizid = optional_param('quizid', 0, PARAM_INT);

admin_externalpage_setup('local_medonex_report', '', ['quizid' => $quizid]);
$context = context_system::instance();
require_capability('local/medonex_report:viewall', $context);

$baseurl = new moodle_url('/local/medonex_report/index.php', ['quizid' => $quizid]);

// Recalculate button.
if (optional_param('recalculate', 0, PARAM_BOOL) && confirm_sesskey()) {
    core_php_time_limit::raise(600);
    [$done, $failed] = calculator::recalculate_all($quizid);
    redirect($baseurl, get_string('recalculated', 'local_medonex_report', (object) ['done' => $done, 'failed' => $failed]),
            null, $failed ? \core\output\notification::NOTIFY_WARNING : \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('resultsreport', 'local_medonex_report'));

// Exam filter and recalculate button.
$quizzes = $DB->get_records_sql_menu(
    "SELECT q.id, " . $DB->sql_concat('c.shortname', "' - '", 'q.name') . "
       FROM {quiz} q
       JOIN {course} c ON c.id = q.course
   ORDER BY c.shortname, q.name");
echo html_writer::start_div('d-flex flex-wrap align-items-center gap-3 mb-3');
echo $OUTPUT->single_select(new moodle_url('/local/medonex_report/index.php'), 'quizid',
        [0 => get_string('allexams', 'local_medonex_report')] + $quizzes, $quizid, null, null,
        ['label' => get_string('exam', 'local_medonex_report')]);
echo $OUTPUT->single_button(new moodle_url($baseurl, ['recalculate' => 1]),
        get_string('recalculate', 'local_medonex_report'), 'post');
echo $OUTPUT->single_button(new moodle_url('/local/medonex_report/zip.php', ['quizid' => $quizid]),
        get_string('downloadzip', 'local_medonex_report'), 'post');
echo $OUTPUT->single_button(new moodle_url('/local/medonex_report/zip.php', ['quizid' => $quizid, 'full' => 1]),
        get_string('downloadzip_type', 'local_medonex_report'), 'post');
echo html_writer::span(get_string('recalculate_help', 'local_medonex_report'), 'text-muted small');
echo html_writer::end_div();

// Results.
$params = [];
$where = '';
if ($quizid) {
    $where = 'WHERE r.quizid = :quizid';
    $params['quizid'] = $quizid;
}
$userfields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
$results = $DB->get_records_sql(
    "SELECT r.*, q.name AS quizname, c.shortname AS courseshortname, $userfields
       FROM {local_medonex_result} r
       JOIN {quiz} q ON q.id = r.quizid
       JOIN {course} c ON c.id = r.courseid
       JOIN {user} u ON u.id = r.userid
       $where
   ORDER BY r.timefinish DESC", $params);

if (!$results) {
    echo $OUTPUT->notification(get_string('noresults', 'local_medonex_report'), 'info');
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->attributes['class'] = 'generaltable table-sm';
$table->head = [
    get_string('candidate', 'local_medonex_report'),
    get_string('agency', 'local_medonex_report'),
    get_string('exam', 'local_medonex_report'),
    get_string('finished', 'local_medonex_report'),
    get_string('score', 'local_medonex_report'),
    get_string('result', 'local_medonex_report'),
    get_string('band', 'local_medonex_report'),
    get_string('certcode', 'local_medonex_report'),
    get_string('validuntil', 'local_medonex_report'),
    get_string('details', 'local_medonex_report'),
];
foreach ($results as $r) {
    $validuntil = '-';
    if ($r->certcode) {
        $validuntil = $r->validuntil ? userdate($r->validuntil, get_string('strftimedatefullshort', 'langconfig'))
                : get_string('neverexpires', 'local_medonex_report');
    }
    $table->data[] = [
        fullname($r),
        s($r->agency),
        s($r->courseshortname . ' - ' . $r->quizname),
        helper::date((int) $r->timefinish),
        helper::pct($r->scorepct) . ' (' . helper::num($r->earned) . '/' . helper::num($r->possible) . ')',
        helper::badge('outcome', $r->outcome),
        helper::badge('band', $r->band),
        $r->certcode ? html_writer::tag('code', s($r->certcode)) : '-',
        $validuntil,
        html_writer::link(new moodle_url('/local/medonex_report/attempt.php', ['id' => $r->id]),
                get_string('details', 'local_medonex_report')),
    ];
}
echo html_writer::table($table);

echo $OUTPUT->footer();
