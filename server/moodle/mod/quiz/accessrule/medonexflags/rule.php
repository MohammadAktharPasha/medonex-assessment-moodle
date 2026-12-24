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
 * Quiz access rule: webcam flag proctoring.
 *
 * Watches the webcam in the student's browser and saves a snapshot only when
 * suspicious behaviour is detected (looking away, no face, multiple faces,
 * camera stopped). Teachers review the evidence; grades are never changed.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_quiz\form\preflight_check_form;
use mod_quiz\local\access_rule_base;
use mod_quiz\quiz_settings;
use quizaccess_medonexflags\helper;

/**
 * Webcam flag proctoring rule.
 */
class quizaccess_medonexflags extends access_rule_base {

    /**
     * Create the rule if this quiz has it switched on.
     *
     * @param quiz_settings $quizobj
     * @param int $timenow
     * @param bool $canignoretimelimits
     * @return self|null
     */
    public static function make(quiz_settings $quizobj, $timenow, $canignoretimelimits) {
        if (empty($quizobj->get_quiz()->medonexflagsenabled)) {
            return null;
        }
        return new self($quizobj, $timenow);
    }

    /**
     * Ask for consent before a new attempt starts.
     *
     * @param int|null $attemptid
     * @return bool
     */
    public function is_preflight_check_required($attemptid) {
        return empty($attemptid);
    }

    /**
     * The consent checkbox shown before the attempt.
     *
     * @param preflight_check_form $quizform
     * @param MoodleQuickForm $mform
     * @param int|null $attemptid
     */
    public function add_preflight_check_form_fields(preflight_check_form $quizform, MoodleQuickForm $mform, $attemptid) {
        $mform->addElement('header', 'medonexflagsheader', get_string('consentheader', 'quizaccess_medonexflags'));
        $mform->addElement('static', 'medonexflagsinfo', '', get_string('consenttext', 'quizaccess_medonexflags'));
        $mform->addElement('checkbox', 'medonexflagsconsent', '', get_string('consentcheckbox', 'quizaccess_medonexflags'));
    }

    /**
     * Consent is required.
     *
     * @param array $data
     * @param array $files
     * @param array $errors
     * @param int|null $attemptid
     * @return array
     */
    public function validate_preflight_check($data, $files, $errors, $attemptid) {
        if (empty($data['medonexflagsconsent'])) {
            $errors['medonexflagsconsent'] = get_string('consentrequired', 'quizaccess_medonexflags');
        }
        return $errors;
    }

    /**
     * Shown on the quiz front page. Teachers also get a link to the report.
     *
     * @return array|string
     */
    public function description() {
        $messages = [get_string('ruledescription', 'quizaccess_medonexflags')];
        $context = $this->quizobj->get_context();
        if (has_capability('quizaccess/medonexflags:viewreport', $context)) {
            $url = new moodle_url('/mod/quiz/accessrule/medonexflags/report.php', ['cmid' => $this->quizobj->get_cmid()]);
            $messages[] = html_writer::link($url, get_string('viewreport', 'quizaccess_medonexflags'),
                ['class' => 'btn btn-secondary btn-sm']);
            $messages[] = html_writer::link(new moodle_url('/mod/quiz/accessrule/medonexflags/calibrate.php'),
                get_string('calibratelink', 'quizaccess_medonexflags'), ['class' => 'btn btn-outline-secondary btn-sm']);
        }
        return $messages;
    }

    /**
     * Start webcam monitoring on the attempt and summary pages.
     *
     * @param moodle_page $page
     */
    public function setup_attempt_page($page) {
        global $DB, $USER;

        if (!in_array($page->pagetype, ['mod-quiz-attempt', 'mod-quiz-summary'])) {
            return; // Not on the review page.
        }
        $attemptid = optional_param('attempt', 0, PARAM_INT);
        if (!$attemptid) {
            return;
        }
        $attempt = $DB->get_record('quiz_attempts', ['id' => $attemptid], 'id, userid, state, quiz');
        if (!$attempt || $attempt->userid != $USER->id || $attempt->state !== 'inprogress'
                || $attempt->quiz != $this->quiz->id) {
            return; // Only watch the student's own live attempt.
        }

        $base = new moodle_url('/mod/quiz/accessrule/medonexflags/lib/mediapipe');
        $config = [
            'attemptid' => (int)$attemptid,
            'page' => $page->pagetype === 'mod-quiz-attempt' ? optional_param('page', 0, PARAM_INT) : -1,
            'wasmbase' => $base->out(false) . '/wasm',
            'modelurl' => $base->out(false) . '/face_landmarker.task',
            'thresholds' => helper::thresholds($this->quiz->medonexflagssensitivity ?? 'medium'),
            'detectphone' => !empty($this->quiz->medonexflagsdetectphone),
            'phonemodelurl' => $base->out(false) . '/efficientdet_lite0.tflite',
        ];
        $page->requires->js(new moodle_url('/mod/quiz/accessrule/medonexflags/lib/mediapipe/vision_bundle.js'), true);
        $page->requires->js_call_amd('quizaccess_medonexflags/monitor', 'init', [$config]);
    }

    /**
     * Settings in Quiz settings → Extra restrictions on attempts.
     *
     * @param mod_quiz_mod_form $quizform
     * @param MoodleQuickForm $mform
     */
    public static function add_settings_form_fields(mod_quiz_mod_form $quizform, MoodleQuickForm $mform) {
        $mform->addElement('selectyesno', 'medonexflagsenabled', get_string('enabled', 'quizaccess_medonexflags'));
        $mform->addHelpButton('medonexflagsenabled', 'enabled', 'quizaccess_medonexflags');
        $mform->setDefault('medonexflagsenabled', 0);

        $mform->addElement('select', 'medonexflagssensitivity', get_string('sensitivity', 'quizaccess_medonexflags'),
            helper::sensitivity_options());
        $mform->addHelpButton('medonexflagssensitivity', 'sensitivity', 'quizaccess_medonexflags');
        $mform->setDefault('medonexflagssensitivity', get_config('quizaccess_medonexflags', 'defaultsensitivity') ?: 'medium');
        $mform->hideIf('medonexflagssensitivity', 'medonexflagsenabled', 'eq', 0);

        $mform->addElement('selectyesno', 'medonexflagsdetectphone', get_string('detectphone', 'quizaccess_medonexflags'));
        $mform->addHelpButton('medonexflagsdetectphone', 'detectphone', 'quizaccess_medonexflags');
        $mform->setDefault('medonexflagsdetectphone', 0);
        $mform->hideIf('medonexflagsdetectphone', 'medonexflagsenabled', 'eq', 0);
    }

    /**
     * Save the per-quiz settings.
     *
     * @param stdClass $quiz
     */
    public static function save_settings($quiz) {
        global $DB;
        if (!isset($quiz->medonexflagsenabled)) {
            return;
        }
        $sensitivity = $quiz->medonexflagssensitivity ?? 'medium';
        if (!array_key_exists($sensitivity, helper::sensitivity_options())) {
            $sensitivity = 'medium';
        }
        $record = $DB->get_record('quizaccess_medonexflags', ['quizid' => $quiz->id]);
        if ($record) {
            $record->enabled = empty($quiz->medonexflagsenabled) ? 0 : 1;
            $record->sensitivity = $sensitivity;
            $record->detectphone = empty($quiz->medonexflagsdetectphone) ? 0 : 1;
            $DB->update_record('quizaccess_medonexflags', $record);
        } else if (!empty($quiz->medonexflagsenabled)) {
            $DB->insert_record('quizaccess_medonexflags', (object)[
                'quizid' => $quiz->id,
                'enabled' => 1,
                'sensitivity' => $sensitivity,
                'detectphone' => empty($quiz->medonexflagsdetectphone) ? 0 : 1,
            ]);
        }
    }

    /**
     * Remove settings and evidence when the quiz is deleted.
     *
     * @param stdClass $quiz
     */
    public static function delete_settings($quiz) {
        global $DB;
        helper::delete_events('quizid = ?', [$quiz->id]);
        $DB->delete_records_select('quizaccess_medonexflags_rv',
            'attemptid IN (SELECT id FROM {quiz_attempts} WHERE quiz = ?)', [$quiz->id]);
        $DB->delete_records('quizaccess_medonexflags', ['quizid' => $quiz->id]);
    }

    /**
     * Load settings together with the quiz.
     *
     * @param int $quizid
     * @return array
     */
    public static function get_settings_sql($quizid) {
        return [
            'medonexflags.enabled AS medonexflagsenabled, medonexflags.sensitivity AS medonexflagssensitivity, ' .
                'medonexflags.detectphone AS medonexflagsdetectphone',
            'LEFT JOIN {quizaccess_medonexflags} medonexflags ON medonexflags.quizid = quiz.id',
            [],
        ];
    }
}
