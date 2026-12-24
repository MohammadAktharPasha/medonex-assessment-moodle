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
 * Live MediaPipe detection test: see what would be flagged, without taking a quiz.
 * Runs entirely in the browser; nothing is saved or uploaded.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../../config.php');

use quizaccess_medonexflags\helper;

require_login();

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/mod/quiz/accessrule/medonexflags/calibrate.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('calibrate', 'quizaccess_medonexflags'));
$PAGE->set_heading(get_string('calibrate', 'quizaccess_medonexflags'));

$base = (new moodle_url('/mod/quiz/accessrule/medonexflags/lib/mediapipe'))->out(false);
$presets = [];
foreach (array_keys(helper::sensitivity_options()) as $level) {
    $presets[$level] = helper::thresholds($level);
}
$names = [];
foreach (helper::flag_types() as $type) {
    $names[$type] = get_string('flag_' . $type, 'quizaccess_medonexflags');
}
$PAGE->requires->js(new moodle_url('/mod/quiz/accessrule/medonexflags/lib/mediapipe/vision_bundle.js'), true);
$PAGE->requires->js_call_amd('quizaccess_medonexflags/calibrate', 'init', [[
    'wasmbase' => $base . '/wasm',
    'modelurl' => $base . '/face_landmarker.task',
    'phonemodelurl' => $base . '/efficientdet_lite0.tflite',
    'presets' => $presets,
    'names' => $names,
    'str' => [
        'ok' => get_string('cal_ok', 'quizaccess_medonexflags'),
        'flagged' => get_string('cal_flagged', 'quizaccess_medonexflags'),
        'cooldown' => get_string('cal_cooldown', 'quizaccess_medonexflags'),
        'loading' => get_string('cal_loading', 'quizaccess_medonexflags'),
        'running' => get_string('cal_running', 'quizaccess_medonexflags'),
        'error' => get_string('cal_error', 'quizaccess_medonexflags'),
    ],
]]);

$default = get_config('quizaccess_medonexflags', 'defaultsensitivity') ?: 'medium';

echo $OUTPUT->header();
echo html_writer::div(get_string('cal_intro', 'quizaccess_medonexflags'), 'alert alert-info');

// Controls.
echo html_writer::start_div('d-flex flex-wrap align-items-center gap-2 mb-3');
echo html_writer::tag('button', get_string('cal_start', 'quizaccess_medonexflags'),
    ['id' => 'mf-start', 'type' => 'button', 'class' => 'btn btn-primary']);
echo html_writer::label(get_string('sensitivity', 'quizaccess_medonexflags'), 'mf-sensitivity', true, ['class' => 'ms-3 mb-0']);
echo html_writer::select(helper::sensitivity_options(), 'sensitivity', $default, false,
    ['id' => 'mf-sensitivity', 'class' => 'form-select w-auto']);
echo html_writer::span('', 'ms-3 text-muted', ['id' => 'mf-status']);
echo html_writer::end_div();

echo html_writer::start_div('row');
// Camera with landmark overlay.
echo html_writer::start_div('col-md-6 mb-3');
echo html_writer::start_div('', ['style' => 'position:relative;transform:scaleX(-1);background:#222;border-radius:8px;overflow:hidden']);
echo html_writer::tag('video', '', ['id' => 'mf-video', 'playsinline' => 'playsinline', 'muted' => 'muted',
    'style' => 'width:100%;display:block']);
echo html_writer::tag('canvas', '', ['id' => 'mf-overlay', 'style' => 'position:absolute;left:0;top:0;width:100%;height:100%']);
echo html_writer::end_div();
echo html_writer::end_div();

// Live readings and flag states.
echo html_writer::start_div('col-md-6 mb-3');
$rows = [
    [get_string('cal_faces', 'quizaccess_medonexflags'), html_writer::span('–', '', ['id' => 'mf-faces'])],
    [get_string('cal_yaw', 'quizaccess_medonexflags'), html_writer::span('–', '', ['id' => 'mf-yaw'])],
    [get_string('cal_pitch', 'quizaccess_medonexflags'), html_writer::span('–', '', ['id' => 'mf-pitch'])],
    [get_string('cal_fps', 'quizaccess_medonexflags'), html_writer::span('–', '', ['id' => 'mf-fps'])],
    [get_string('cal_phone', 'quizaccess_medonexflags'), html_writer::span('–', '', ['id' => 'mf-phone'])],
];
foreach (['lookaway', 'noface', 'multiface', 'phone'] as $type) {
    $rows[] = [
        html_writer::tag('strong', $names[$type]),
        html_writer::div(html_writer::div('', 'progress-bar', ['id' => 'mf-bar-' . $type, 'style' => 'width:0%']),
            'progress mb-1', ['style' => 'height:8px']) .
        html_writer::span(get_string('cal_ok', 'quizaccess_medonexflags'), 'small', ['id' => 'mf-state-' . $type]),
    ];
}
$table = new html_table();
$table->attributes['class'] = 'table table-sm';
$table->data = $rows;
echo html_writer::table($table);
echo html_writer::end_div();
echo html_writer::end_div();

// Would-be-flagged log.
echo html_writer::start_div('d-flex align-items-center mb-2');
echo html_writer::tag('h4', get_string('cal_log', 'quizaccess_medonexflags'), ['class' => 'h5 mb-0 me-3']);
echo html_writer::tag('button', get_string('cal_clear', 'quizaccess_medonexflags'),
    ['id' => 'mf-clear', 'type' => 'button', 'class' => 'btn btn-sm btn-outline-secondary']);
echo html_writer::end_div();
echo html_writer::div(get_string('cal_lognone', 'quizaccess_medonexflags'), 'text-muted', ['id' => 'mf-lognone']);
echo html_writer::div('', 'medonexflags-gallery', ['id' => 'mf-log']);

echo $OUTPUT->footer();
