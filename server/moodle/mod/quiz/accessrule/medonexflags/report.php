<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Screen B: integrity summary for one quiz (one row per attempt).
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');

use quizaccess_medonexflags\helper;

$cmid = required_param('cmid', PARAM_INT);
$cm = get_coursemodule_from_id('quiz', $cmid, 0, false, MUST_EXIST);
$course = get_course($cm->course);
$quiz = $DB->get_record('quiz', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, false, $cm);
$context = context_module::instance($cm->id);
require_capability('quizaccess/medonexflags:viewreport', $context);

$url = new moodle_url('/mod/quiz/accessrule/medonexflags/report.php', ['cmid' => $cmid]);
$PAGE->set_url($url);
$PAGE->set_title(get_string('reporttitle', 'quizaccess_medonexflags') . ': ' . format_string($quiz->name));
$PAGE->set_heading($course->fullname);
$PAGE->set_pagelayout('report');
$PAGE->activityheader->disable();

$namefields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
$attempts = $DB->get_records_sql("
        SELECT qa.id, qa.userid, qa.attempt, qa.state, qa.timestart, qa.timefinish, $namefields
          FROM {quiz_attempts} qa
          JOIN {user} u ON u.id = qa.userid
         WHERE qa.quiz = :quizid AND qa.preview = 0
      ORDER BY u.lastname, u.firstname, qa.attempt", ['quizid' => $quiz->id]);

$events = $DB->get_records('quizaccess_medonexflags_ev', ['quizid' => $quiz->id], 'timecreated',
    'id, attemptid, flagtype, duration');
$byattempt = [];
foreach ($events as $e) {
    $byattempt[$e->attemptid][] = $e;
}
$reviews = $DB->get_records_list('quizaccess_medonexflags_rv', 'attemptid', array_keys($attempts) ?: [0], '',
    'attemptid, timereviewed');

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('reporttitle', 'quizaccess_medonexflags') . ': ' . format_string($quiz->name));
echo html_writer::div(get_string('reportintro', 'quizaccess_medonexflags'), 'alert alert-info');

if (!helper::get_quiz_settings($quiz->id)) {
    echo $OUTPUT->notification(get_string('notenabled', 'quizaccess_medonexflags'), 'warning');
}

if (!$attempts) {
    echo $OUTPUT->notification(get_string('noattempts', 'quizaccess_medonexflags'), 'info');
} else {
    $table = new html_table();
    $table->attributes['class'] = 'generaltable medonexflags-table';
    $table->head = [
        get_string('student', 'quizaccess_medonexflags'),
        get_string('attempt', 'quizaccess_medonexflags'),
        get_string('started', 'quizaccess_medonexflags'),
    ];
    foreach (helper::flag_types() as $type) {
        $table->head[] = get_string('flag_' . $type, 'quizaccess_medonexflags');
    }
    $table->head[] = get_string('rating', 'quizaccess_medonexflags');
    $table->head[] = get_string('reviewed', 'quizaccess_medonexflags');
    $table->head[] = '';

    foreach ($attempts as $a) {
        $summary = helper::summarise($byattempt[$a->id] ?? []);
        $row = [
            fullname($a),
            $a->attempt . ($a->state === 'inprogress' ? ' (' . get_string('inprogress', 'quizaccess_medonexflags') . ')' : ''),
            userdate($a->timestart, get_string('strftimedatetimeshort', 'langconfig')),
        ];
        foreach (helper::flag_types() as $type) {
            $n = $summary['counts'][$type];
            $row[] = $n ? html_writer::tag('strong', $n) : '0';
        }
        $row[] = helper::rating_badge(helper::rating($summary));
        $row[] = isset($reviews[$a->id]) ? get_string('yes') : '-';
        $row[] = html_writer::link(
            new moodle_url('/mod/quiz/accessrule/medonexflags/attempt.php', ['attemptid' => $a->id]),
            get_string('view'), ['class' => 'btn btn-sm btn-primary']);
        $table->data[] = $row;
    }
    echo html_writer::table($table);
}

echo html_writer::div(get_string('ratinglegend', 'quizaccess_medonexflags'), 'small text-muted mt-2');
echo $OUTPUT->footer();
