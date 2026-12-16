<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Medonex results: full breakdown of one attempt (admin view, shows correct answers).
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_medonex_report\output\helper;

$id = required_param('id', PARAM_INT);

admin_externalpage_setup('local_medonex_report', '', null, new moodle_url('/local/medonex_report/attempt.php', ['id' => $id]));
require_capability('local/medonex_report:viewall', context_system::instance());

$r = $DB->get_record('local_medonex_result', ['id' => $id], '*', MUST_EXIST);
$user = $DB->get_record('user', ['id' => $r->userid], '*', MUST_EXIST);
$quiz = $DB->get_record('quiz', ['id' => $r->quizid], 'id, name', MUST_EXIST);
$course = $DB->get_record('course', ['id' => $r->courseid], 'id, fullname, shortname', MUST_EXIST);

$PAGE->navbar->add(get_string('attemptresult', 'local_medonex_report'));
$plugin = 'local_medonex_report';

echo $OUTPUT->header();
echo $OUTPUT->heading(format_string($quiz->name) . ': ' . fullname($user));
echo html_writer::div(
    html_writer::link(new moodle_url('/local/medonex_report/index.php', ['quizid' => $r->quizid]),
        get_string('backtolist', $plugin)) . ' | ' .
    html_writer::link(new moodle_url('/mod/quiz/review.php', ['attempt' => $r->attemptid]),
        get_string('reviewattempt', $plugin)), 'mb-3');
echo html_writer::div(
    html_writer::link(new moodle_url('/local/medonex_report/download.php', ['id' => $r->id]),
        $OUTPUT->pix_icon('f/pdf', '') . ' ' . get_string('downloadcandidate', $plugin), ['class' => 'btn btn-primary me-2']) .
    html_writer::link(new moodle_url('/local/medonex_report/download.php', ['id' => $r->id, 'full' => 1]),
        $OUTPUT->pix_icon('f/pdf', '') . ' ' . get_string('downloadfull', $plugin), ['class' => 'btn btn-secondary']),
    'mb-4');

// Overall.
echo $OUTPUT->heading(get_string('overall', $plugin), 3);
$validuntil = '-';
if ($r->certcode) {
    $validuntil = $r->validuntil ? userdate($r->validuntil, get_string('strftimedatefullshort', 'langconfig'))
            : get_string('neverexpires', $plugin);
}
$overall = new html_table();
$overall->attributes['class'] = 'generaltable table-sm w-auto';
$overall->data = [
    [get_string('candidate', $plugin), fullname($user) . ' (' . s($user->email) . ')'],
    [get_string('agency', $plugin), s($r->agency) ?: '-'],
    [get_string('course', $plugin), format_string($course->fullname)],
    [get_string('discipline', $plugin), s($r->discipline) ?: '-'],
    [get_string('contacthours', $plugin), helper::num($r->contacthours)],
    [get_string('assigned', $plugin), helper::date((int) $r->timeassigned)],
    [get_string('started', $plugin), helper::date((int) $r->timestart)],
    [get_string('finished', $plugin), helper::date((int) $r->timefinish)],
    [get_string('timetaken', $plugin), format_time((int) $r->timetaken)],
    [get_string('score', $plugin), html_writer::tag('strong', helper::pct($r->scorepct)) .
        ' (' . helper::num($r->earned) . ' / ' . helper::num($r->possible) . ' marks)'],
    [get_string('passmark', $plugin), $r->passpct > 0 ? helper::pct($r->passpct) : '-'],
    [get_string('result', $plugin), helper::badge('outcome', $r->outcome)],
    [get_string('band', $plugin), helper::badge('band', $r->band)],
    [get_string('questions', $plugin), $r->numquestions . ': ' .
        $r->numcorrect . ' ' . get_string('correct', $plugin) . ', ' .
        $r->numwrong . ' ' . get_string('incorrect', $plugin) . ', ' .
        $r->numpartial . ' ' . get_string('partial', $plugin) . ', ' .
        $r->numblank . ' ' . get_string('notanswered', $plugin)],
    [get_string('certcode', $plugin), $r->certcode ? html_writer::tag('code', s($r->certcode)) : '-'],
    [get_string('validuntil', $plugin), $validuntil],
];
echo html_writer::table($overall);

// Category-wise, skill-wise, level-wise.
$groups = $DB->get_records('local_medonex_result_grp', ['resultid' => $r->id], 'sortorder');
foreach (['category' => 'bycategory', 'skill' => 'byskill', 'level' => 'bylevel'] as $type => $headingkey) {
    $rows = array_filter($groups, fn($g) => $g->grouptype === $type);
    if (!$rows) {
        continue;
    }
    echo $OUTPUT->heading(get_string($headingkey, $plugin), 3);
    $t = new html_table();
    $t->attributes['class'] = 'generaltable table-sm w-auto';
    $t->head = [get_string('group', $plugin), get_string('questions', $plugin), get_string('correct', $plugin),
        get_string('marks', $plugin), get_string('percent', $plugin), get_string('band', $plugin)];
    foreach ($rows as $g) {
        $t->data[] = [s($g->groupname), $g->numquestions, $g->numcorrect,
            helper::num($g->earned) . ' / ' . helper::num($g->possible), helper::pct($g->pct), helper::badge('band', $g->band)];
    }
    echo html_writer::table($t);
}

// Question-wise.
echo $OUTPUT->heading(get_string('byquestion', $plugin), 3);
$questions = $DB->get_records('local_medonex_result_q', ['resultid' => $r->id], 'slot');
$t = new html_table();
$t->attributes['class'] = 'generaltable table-sm';
$t->head = ['#', get_string('code', $plugin), get_string('question', $plugin), get_string('category', $plugin),
    get_string('skillarea', $plugin), get_string('level', $plugin), get_string('standardref', $plugin),
    get_string('status', $plugin), get_string('marks', $plugin), get_string('response', $plugin),
    get_string('rightanswer', $plugin)];
$i = 0;
foreach ($questions as $q) {
    $i++;
    $t->data[] = [
        $i,
        s($q->idnumber),
        s(shorten_text($q->questiontext, 160)),
        s($q->categoryname),
        s($q->skillarea) ?: '-',
        s($q->proficiencylevel) ?: '-',
        s($q->standardref) ?: '-',
        helper::badge('status', $q->status),
        helper::num($q->mark) . ' / ' . helper::num($q->maxmark),
        s((string) $q->response) ?: '-',
        s((string) $q->rightanswer),
    ];
}
echo html_writer::table($t);

echo html_writer::div(get_string('lastcalculated', $plugin, helper::date((int) $r->timecalculated)), 'text-muted small');
echo $OUTPUT->footer();
