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
 * Screen C: one attempt's timeline, snapshot gallery and human review.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');

use quizaccess_medonexflags\helper;

$attemptid = required_param('attemptid', PARAM_INT);
$attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid], '*', MUST_EXIST);
$quiz = $DB->get_record('quiz', ['id' => $attempt->quiz], '*', MUST_EXIST);
$cm = get_coursemodule_from_instance('quiz', $quiz->id, 0, false, MUST_EXIST);
$course = get_course($cm->course);

require_login($course, false, $cm);
$context = context_module::instance($cm->id);
require_capability('quizaccess/medonexflags:viewreport', $context);
$canreview = has_capability('quizaccess/medonexflags:review', $context);

$url = new moodle_url('/mod/quiz/accessrule/medonexflags/attempt.php', ['attemptid' => $attemptid]);
$reporturl = new moodle_url('/mod/quiz/accessrule/medonexflags/report.php', ['cmid' => $cm->id]);
$PAGE->set_url($url);
$PAGE->set_pagelayout('report');
$PAGE->activityheader->disable();
$student = core_user::get_user($attempt->userid, '*', MUST_EXIST);

// Save the human review.
if ($canreview && optional_param('savereview', false, PARAM_BOOL) && confirm_sesskey()) {
    $note = optional_param('note', '', PARAM_TEXT);
    $existing = $DB->get_record('quizaccess_medonexflags_rv', ['attemptid' => $attemptid]);
    $rec = (object)['attemptid' => $attemptid, 'reviewerid' => $USER->id, 'note' => $note, 'timereviewed' => time()];
    if ($existing) {
        $rec->id = $existing->id;
        $DB->update_record('quizaccess_medonexflags_rv', $rec);
    } else {
        $DB->insert_record('quizaccess_medonexflags_rv', $rec);
    }
    redirect($url, get_string('reviewsaved', 'quizaccess_medonexflags'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$title = get_string('attempttitle', 'quizaccess_medonexflags', (object)[
    'name' => fullname($student), 'attempt' => $attempt->attempt]);
$PAGE->set_title($title);
$PAGE->set_heading($course->fullname);
$PAGE->navbar->add(get_string('reporttitle', 'quizaccess_medonexflags'), $reporturl);
$PAGE->navbar->add($title);
$PAGE->requires->js_call_amd('quizaccess_medonexflags/gallery', 'init');

$events = $DB->get_records('quizaccess_medonexflags_ev', ['attemptid' => $attemptid], 'timecreated, id');
$summary = helper::summarise($events);
$review = $DB->get_record('quizaccess_medonexflags_rv', ['attemptid' => $attemptid]);

// Map quiz page numbers to the question numbers shown to the student.
$pagequestions = [];
try {
    $attemptobj = \mod_quiz\quiz_attempt::create($attemptid);
    for ($p = 0; $p < $attemptobj->get_num_pages(); $p++) {
        $nums = [];
        foreach ($attemptobj->get_slots($p) as $slot) {
            $n = $attemptobj->get_question_number($slot);
            if ($n !== '' && $n !== null) {
                $nums[] = $n;
            }
        }
        $pagequestions[$p] = implode(', ', $nums);
    }
} catch (Throwable $e) {
    $pagequestions = [];
}
$where = function(int $page) use ($pagequestions): string {
    if ($page < 0) {
        return get_string('summarypage', 'quizaccess_medonexflags');
    }
    if (!empty($pagequestions[$page])) {
        return get_string('questionsx', 'quizaccess_medonexflags', $pagequestions[$page]);
    }
    return get_string('pagex', 'quizaccess_medonexflags', $page + 1);
};

echo $OUTPUT->header();
echo html_writer::link($reporturl, '← ' . get_string('backtoreport', 'quizaccess_medonexflags'), ['class' => 'd-block mb-2']);
echo $OUTPUT->heading($title);

// Summary line.
$start = (int)$attempt->timestart;
$end = (int)($attempt->timefinish ?: time());
$parts = [
    html_writer::tag('strong', format_string($quiz->name)),
    userdate($start) . ' → ' . ($attempt->timefinish ? userdate($end) : get_string('inprogress', 'quizaccess_medonexflags')),
    get_string('rating', 'quizaccess_medonexflags') . ': ' . helper::rating_badge(helper::rating($summary)),
];
echo html_writer::div(implode(' &nbsp;·&nbsp; ', $parts), 'mb-3');

$countbits = [];
foreach (helper::flag_types() as $type) {
    $countbits[] = html_writer::span(get_string('flag_' . $type, 'quizaccess_medonexflags') . ' ×' . $summary['counts'][$type],
        'badge medonexflags-type-' . $type . ' me-1');
}
echo html_writer::div(implode('', $countbits), 'mb-3');

// Timeline bar across the attempt.
$span = max(1, $end - $start);
$dots = '';
foreach ($events as $e) {
    $left = max(0, min(100, ($e->timecreated - $start) / $span * 100));
    $label = get_string('flag_' . $e->flagtype, 'quizaccess_medonexflags') . ' · ' . userdate($e->timecreated,
        get_string('strftimetime', 'langconfig'));
    $dots .= html_writer::link('#medonexflags-ev-' . $e->id, '', [
        'class' => 'medonexflags-dot-tl medonexflags-type-' . $e->flagtype,
        'style' => 'left:' . round($left, 2) . '%',
        'title' => $label,
        'aria-label' => $label,
    ]);
}
echo html_writer::tag('h4', get_string('timeline', 'quizaccess_medonexflags'), ['class' => 'h5']);
echo html_writer::div($dots, 'medonexflags-timeline');
echo html_writer::div(
    html_writer::span(userdate($start, get_string('strftimetime', 'langconfig'))) .
    html_writer::span(userdate($end, get_string('strftimetime', 'langconfig'))),
    'd-flex justify-content-between small text-muted mb-4');

// Gallery.
echo html_writer::tag('h4', get_string('snapshots', 'quizaccess_medonexflags'), ['class' => 'h5']);
if (!$events) {
    echo $OUTPUT->notification(get_string('noflags', 'quizaccess_medonexflags'), 'success');
} else {
    $options = ['' => get_string('allflags', 'quizaccess_medonexflags')];
    foreach (helper::flag_types() as $type) {
        $options[$type] = get_string('flag_' . $type, 'quizaccess_medonexflags');
    }
    echo html_writer::div(
        html_writer::label(get_string('filter', 'quizaccess_medonexflags'), 'medonexflags-filter', true, ['class' => 'me-2']) .
        html_writer::select($options, 'filter', '', false, ['id' => 'medonexflags-filter', 'class' => 'form-select w-auto d-inline-block']),
        'mb-3');

    $cards = '';
    foreach ($events as $e) {
        $flagname = get_string('flag_' . $e->flagtype, 'quizaccess_medonexflags');
        $time = userdate($e->timecreated, get_string('strftimetime', 'langconfig'));
        $caption = html_writer::tag('strong', $flagname) . html_writer::empty_tag('br') .
            $time . ' · ' . s($where((int)$e->page)) . html_writer::empty_tag('br') .
            get_string('lasted', 'quizaccess_medonexflags', $e->duration);
        if ($e->hasimage) {
            $src = helper::snapshot_url($context, $e->id);
            $img = html_writer::link($src, html_writer::empty_tag('img', [
                'src' => $src, 'alt' => $flagname . ' ' . $time, 'class' => 'card-img-top', 'loading' => 'lazy']), [
                'data-medonexflags-enlarge' => 1,
                'data-title' => $flagname . ' · ' . $time . ' · ' . $where((int)$e->page),
            ]);
        } else {
            $img = html_writer::div(get_string('noimage', 'quizaccess_medonexflags'), 'medonexflags-noimage');
        }
        $cards .= html_writer::div($img . html_writer::div($caption, 'card-body small'),
            'card medonexflags-card medonexflags-border-' . $e->flagtype,
            ['id' => 'medonexflags-ev-' . $e->id, 'data-medonexflags-type' => $e->flagtype]);
    }
    echo html_writer::div($cards, 'medonexflags-gallery');
}

// Human review.
echo html_writer::tag('h4', get_string('review', 'quizaccess_medonexflags'), ['class' => 'h5 mt-4']);
if ($review) {
    $reviewer = core_user::get_user($review->reviewerid);
    echo html_writer::div(get_string('reviewedby', 'quizaccess_medonexflags', (object)[
        'name' => $reviewer ? fullname($reviewer) : '-',
        'time' => userdate($review->timereviewed),
    ]), 'alert alert-secondary');
}
if ($canreview) {
    $form = html_writer::input_hidden_params($url) .
        html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]) .
        html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'savereview', 'value' => 1]) .
        html_writer::label(get_string('note', 'quizaccess_medonexflags'), 'medonexflags-note') .
        html_writer::tag('textarea', s($review->note ?? ''), [
            'id' => 'medonexflags-note', 'name' => 'note', 'rows' => 3, 'class' => 'form-control mb-2']) .
        html_writer::empty_tag('input', ['type' => 'submit', 'class' => 'btn btn-primary',
            'value' => get_string('markreviewed', 'quizaccess_medonexflags')]);
    echo html_writer::tag('form', $form, ['method' => 'post', 'action' => $url->out_omit_querystring()]);
} else if ($review && $review->note !== '') {
    echo html_writer::div(format_text($review->note, FORMAT_PLAIN), 'border p-2');
}
echo html_writer::div(get_string('humandecision', 'quizaccess_medonexflags'), 'small text-muted mt-3');

echo $OUTPUT->footer();
