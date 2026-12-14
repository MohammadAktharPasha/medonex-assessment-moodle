<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * My results: the logged-in candidate's own exam results and report downloads.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_medonex_report\output\helper;

require_login(null, false);
if (isguestuser()) {
    throw new require_login_exception('Guests have no results');
}
$syscontext = context_system::instance();
require_capability('local/medonex_report:viewown', $syscontext);

$plugin = 'local_medonex_report';
$url = new moodle_url('/local/medonex_report/my.php');
$PAGE->set_url($url);
$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('myresults', $plugin));
$PAGE->set_heading(get_string('myresults', $plugin));

$results = $DB->get_records_sql(
    "SELECT r.*, q.name AS quizname
       FROM {local_medonex_result} r
       JOIN {quiz} q ON q.id = r.quizid
      WHERE r.userid = :userid
   ORDER BY r.timefinish DESC", ['userid' => $USER->id]);

echo $OUTPUT->header();

if (!$results) {
    echo $OUTPUT->notification(get_string('myresults_none', $plugin), 'info');
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->attributes['class'] = 'generaltable';
$table->head = [get_string('exam', $plugin), get_string('finished', $plugin), get_string('score', $plugin),
    get_string('result', $plugin), get_string('band', $plugin), get_string('certcode', $plugin),
    get_string('validuntil', $plugin), ''];
foreach ($results as $r) {
    $validuntil = '-';
    if ($r->certcode) {
        $validuntil = $r->validuntil ? userdate($r->validuntil, get_string('strftimedatefullshort', 'langconfig'))
                : get_string('neverexpires', $plugin);
    }
    $table->data[] = [
        format_string($r->quizname),
        helper::date((int) $r->timefinish),
        helper::pct($r->scorepct),
        helper::badge('outcome', $r->outcome),
        helper::badge('band', $r->band),
        $r->certcode ? html_writer::tag('code', s($r->certcode)) : '-',
        $validuntil,
        html_writer::link(new moodle_url('/local/medonex_report/download.php', ['id' => $r->id]),
            $OUTPUT->pix_icon('f/pdf', '') . ' ' . get_string('downloadmine', $plugin), ['class' => 'btn btn-sm btn-primary']),
    ];
}
echo html_writer::table($table);
echo $OUTPUT->footer();
