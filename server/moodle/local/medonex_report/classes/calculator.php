<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report;

use mod_quiz\quiz_attempt;
use question_state_gaveup;
use question_state_graded;
use question_state_needsgrading;

/**
 * Works out the HSH-style breakdown for one quiz attempt and saves it.
 *
 * Question-wise, category-wise, skill-wise, level-wise and overall results,
 * proficiency bands and the certificate code / expiry.
 *
 * The calculator only READS the quiz attempt. It writes to this plugin's own
 * three tables and nothing else.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class calculator {

    /** Label used when a question has no Skill area / Proficiency level set. */
    const NOT_LABELLED = 'Not labelled';

    /** Order of the level groups in reports. */
    const LEVEL_ORDER = ['Basic' => 1, 'Intermediate' => 2, 'Advanced' => 3];

    /**
     * Calculate and store the result for one attempt.
     *
     * Previews, unfinished attempts and attempts of deleted quizzes are skipped.
     *
     * @param int $attemptid quiz_attempts.id
     * @return int|null the local_medonex_result id, or null if the attempt was skipped.
     */
    public static function calculate(int $attemptid): ?int {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');

        $attemptrow = $DB->get_record('quiz_attempts', ['id' => $attemptid]);
        if (!$attemptrow || $attemptrow->preview || $attemptrow->state !== quiz_attempt::FINISHED) {
            return null;
        }

        $attemptobj = quiz_attempt::create($attemptid);
        $quiz = $attemptobj->get_quiz();
        $cm = $attemptobj->get_cm();
        $courseid = (int) $attemptobj->get_courseid();
        $userid = (int) $attemptobj->get_userid();

        // Question-wise results.
        $questions = [];
        $labels = self::question_labels($attemptobj);
        $categorynames = [];
        foreach ($attemptobj->get_slots() as $slot) {
            $qa = $attemptobj->get_question_attempt($slot);
            $question = $qa->get_question(false);
            if (!$question->length) {
                continue; // Description items are not questions.
            }
            $qid = (int) $question->id;
            $catid = (int) $question->category;
            if (!isset($categorynames[$catid])) {
                $categorynames[$catid] = (string) $DB->get_field('question_categories', 'name', ['id' => $catid]);
            }
            $label = $labels[$qid] ?? [];

            $questions[] = (object) [
                'slot' => $slot,
                'questionid' => $qid,
                'idnumber' => (string) ($question->idnumber ?? ''),
                'questionname' => \core_text::substr((string) $question->name, 0, 255),
                'categoryid' => $catid,
                'categoryname' => $categorynames[$catid],
                'skillarea' => $label['skillarea'] ?? '',
                'proficiencylevel' => $label['proficiencylevel'] ?? '',
                'standardref' => $label['standardref'] ?? '',
                'status' => self::status_of($qa),
                'mark' => (float) ($qa->get_mark() ?? 0),
                'maxmark' => (float) $qa->get_max_mark(),
                'questiontext' => html_to_text(format_text($question->questiontext, $question->questiontextformat,
                        ['noclean' => true, 'para' => false]), 0, false),
                'response' => $qa->get_response_summary(),
                'rightanswer' => $qa->get_right_answer_summary(),
            ];
        }

        // Overall result.
        $counts = ['correct' => 0, 'partial' => 0, 'wrong' => 0, 'blank' => 0, 'pending' => 0];
        $earned = 0.0;
        $possible = 0.0;
        foreach ($questions as $q) {
            $counts[$q->status]++;
            $earned += $q->mark;
            $possible += $q->maxmark;
        }
        $scorepct = $possible > 0 ? round($earned / $possible * 100, 2) : 0.0;

        $gradepass = (float) $DB->get_field('grade_items', 'gradepass',
                ['itemtype' => 'mod', 'itemmodule' => 'quiz', 'iteminstance' => $quiz->id, 'itemnumber' => 0]);
        $passpct = ($gradepass > 0 && $quiz->grade > 0) ? round($gradepass / $quiz->grade * 100, 2) : 0.0;
        if ($counts['pending'] > 0) {
            $outcome = 'pending';
        } else if ($passpct <= 0) {
            $outcome = 'nopassmark';
        } else {
            $outcome = $scorepct >= $passpct ? 'pass' : 'fail';
        }

        // Course settings and candidate details.
        $coursefields = self::course_fields($courseid);
        $validitymonths = (int) ($coursefields['validitymonths'] ?? 0);
        $timefinish = (int) $attemptrow->timefinish;

        $result = (object) [
            'attemptid' => $attemptid,
            'quizid' => (int) $quiz->id,
            'cmid' => (int) $cm->id,
            'courseid' => $courseid,
            'userid' => $userid,
            'attemptnumber' => (int) $attemptrow->attempt,
            'earned' => $earned,
            'possible' => $possible,
            'scorepct' => $scorepct,
            'passpct' => $passpct,
            'outcome' => $outcome,
            'band' => self::band($scorepct),
            'numquestions' => count($questions),
            'numcorrect' => $counts['correct'],
            'numpartial' => $counts['partial'],
            'numwrong' => $counts['wrong'],
            'numblank' => $counts['blank'],
            'numpending' => $counts['pending'],
            'timestart' => (int) $attemptrow->timestart,
            'timefinish' => $timefinish,
            'timetaken' => max(0, $timefinish - (int) $attemptrow->timestart),
            'timeassigned' => self::enrolment_time($courseid, $userid),
            'discipline' => (string) ($coursefields['discipline'] ?? ''),
            'contacthours' => (float) ($coursefields['contacthours'] ?? 0),
            'agency' => self::agency($userid),
            'certcode' => null,
            'validuntil' => 0,
            'timecalculated' => time(),
        ];

        $transaction = $DB->start_delegated_transaction();

        $existing = $DB->get_record('local_medonex_result', ['attemptid' => $attemptid]);
        if ($outcome === 'pass') {
            // Keep the certificate code already issued for this attempt, if any.
            $result->certcode = ($existing && !empty($existing->certcode)) ? $existing->certcode : self::new_certcode();
            $result->validuntil = $validitymonths > 0 ? strtotime("+{$validitymonths} months", $timefinish) : 0;
        }

        if ($existing) {
            $result->id = $existing->id;
            $DB->update_record('local_medonex_result', $result);
            $DB->delete_records('local_medonex_result_q', ['resultid' => $existing->id]);
            $DB->delete_records('local_medonex_result_grp', ['resultid' => $existing->id]);
        } else {
            $result->id = $DB->insert_record('local_medonex_result', $result);
        }

        foreach ($questions as $q) {
            $q->resultid = $result->id;
            $DB->insert_record('local_medonex_result_q', $q);
        }

        foreach (self::groups($questions) as $group) {
            $group->resultid = $result->id;
            $DB->insert_record('local_medonex_result_grp', $group);
        }

        $transaction->allow_commit();
        return (int) $result->id;
    }

    /**
     * Recalculate every finished, non-preview attempt.
     *
     * @param int $quizid limit to one quiz, or 0 for all quizzes.
     * @return array [number calculated, number failed]
     */
    public static function recalculate_all(int $quizid = 0): array {
        global $DB;
        $params = ['state' => quiz_attempt::FINISHED];
        $where = 'state = :state AND preview = 0';
        if ($quizid) {
            $where .= ' AND quiz = :quizid';
            $params['quizid'] = $quizid;
        }
        $ids = $DB->get_fieldset_select('quiz_attempts', 'id', $where, $params);
        $done = 0;
        $failed = 0;
        foreach ($ids as $id) {
            try {
                if (self::calculate((int) $id) !== null) {
                    $done++;
                }
            } catch (\Throwable $e) {
                $failed++;
                debugging("local_medonex_report: attempt {$id} could not be calculated: " . $e->getMessage(),
                        DEBUG_DEVELOPER);
            }
        }
        return [$done, $failed];
    }

    /**
     * Delete stored results for an attempt.
     *
     * @param int $attemptid
     */
    public static function delete_for_attempt(int $attemptid): void {
        global $DB;
        if ($resultid = $DB->get_field('local_medonex_result', 'id', ['attemptid' => $attemptid])) {
            $DB->delete_records('local_medonex_result_q', ['resultid' => $resultid]);
            $DB->delete_records('local_medonex_result_grp', ['resultid' => $resultid]);
            $DB->delete_records('local_medonex_result', ['id' => $resultid]);
        }
    }

    /**
     * Proficiency band for a percentage, using the thresholds in the plugin settings.
     *
     * @param float $pct
     * @return string band key: proficient, competent, needsreview or notcompetent
     */
    public static function band(float $pct): string {
        $proficient = (float) (get_config('local_medonex_report', 'band_proficient') ?: 90);
        $competent = (float) (get_config('local_medonex_report', 'band_competent') ?: 80);
        $needsreview = (float) (get_config('local_medonex_report', 'band_needsreview') ?: 60);
        if ($pct >= $proficient) {
            return 'proficient';
        } else if ($pct >= $competent) {
            return 'competent';
        } else if ($pct >= $needsreview) {
            return 'needsreview';
        }
        return 'notcompetent';
    }

    /**
     * Correct / partial / wrong / blank / pending for one question attempt.
     *
     * @param \question_attempt $qa
     * @return string
     */
    protected static function status_of(\question_attempt $qa): string {
        $state = $qa->get_state();
        if ($state instanceof question_state_gaveup) {
            return 'blank'; // Finished without an answer (e.g. time ran out).
        }
        if ($state instanceof question_state_needsgrading) {
            return 'pending';
        }
        if ($state instanceof question_state_graded) {
            $fraction = (float) $qa->get_fraction();
            if ($fraction >= 0.99999) {
                return 'correct';
            }
            return $fraction <= 0.00001 ? 'wrong' : 'partial';
        }
        return 'blank';
    }

    /**
     * Medonex competency labels (Skill area, Proficiency level, Standard reference) for the questions used.
     *
     * @param quiz_attempt $attemptobj
     * @return array questionid => ['skillarea' => ..., 'proficiencylevel' => ..., 'standardref' => ...]
     */
    protected static function question_labels(quiz_attempt $attemptobj): array {
        $ids = [];
        foreach ($attemptobj->get_slots() as $slot) {
            $ids[] = (int) $attemptobj->get_question_attempt($slot)->get_question_id();
        }
        if (!$ids || !class_exists('\qbank_customfields\customfield\question_handler')) {
            return [];
        }
        $handler = \qbank_customfields\customfield\question_handler::create();
        $labels = [];
        foreach ($handler->get_instances_data($ids, true) as $qid => $datas) {
            foreach ($datas as $data) {
                $shortname = $data->get_field()->get('shortname');
                if (in_array($shortname, ['skillarea', 'proficiencylevel', 'standardref'])) {
                    $labels[$qid][$shortname] = $data->get('id') ? trim(strip_tags((string) $data->export_value())) : '';
                }
            }
        }
        return $labels;
    }

    /**
     * Medonex exam settings of the course (discipline, contacthours, validitymonths).
     *
     * @param int $courseid
     * @return array shortname => value
     */
    protected static function course_fields(int $courseid): array {
        $handler = \core_course\customfield\course_handler::create();
        $values = [];
        foreach ($handler->get_instance_data($courseid, true) as $data) {
            $shortname = $data->get_field()->get('shortname');
            if ($shortname === 'discipline') {
                $values[$shortname] = $data->get('id') ? trim(strip_tags((string) $data->export_value())) : '';
            } else if (in_array($shortname, ['contacthours', 'validitymonths'])) {
                $values[$shortname] = $data->get('id') ? (float) $data->get_value() : 0;
            }
        }
        return $values;
    }

    /**
     * The candidate's Agency / Company profile field.
     *
     * @param int $userid
     * @return string
     */
    protected static function agency(int $userid): string {
        global $DB;
        $sql = "SELECT d.data
                  FROM {user_info_data} d
                  JOIN {user_info_field} f ON f.id = d.fieldid
                 WHERE f.shortname = :shortname AND d.userid = :userid";
        return trim((string) $DB->get_field_sql($sql, ['shortname' => 'agency', 'userid' => $userid]));
    }

    /**
     * When the candidate was assigned the exam (first enrolment in the course).
     *
     * @param int $courseid
     * @param int $userid
     * @return int timestamp, or 0 if unknown
     */
    protected static function enrolment_time(int $courseid, int $userid): int {
        global $DB;
        $sql = "SELECT MIN(CASE WHEN ue.timestart > 0 THEN ue.timestart ELSE ue.timecreated END)
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                 WHERE e.courseid = :courseid AND ue.userid = :userid";
        return (int) $DB->get_field_sql($sql, ['courseid' => $courseid, 'userid' => $userid]);
    }

    /**
     * A new unique 14-character certificate code (0-9, A-F), like the HSH codes.
     *
     * @return string
     */
    protected static function new_certcode(): string {
        global $DB;
        do {
            $code = strtoupper(bin2hex(random_bytes(7)));
        } while ($DB->record_exists('local_medonex_result', ['certcode' => $code]));
        return $code;
    }

    /**
     * Category-wise, skill-wise and level-wise totals.
     *
     * @param array $questions question-wise rows
     * @return array of group rows
     */
    protected static function groups(array $questions): array {
        $groups = [];
        foreach ($questions as $q) {
            $keys = [
                'category' => $q->categoryname,
                'skill' => $q->skillarea !== '' ? $q->skillarea : self::NOT_LABELLED,
                'level' => $q->proficiencylevel !== '' ? $q->proficiencylevel : self::NOT_LABELLED,
            ];
            foreach ($keys as $type => $name) {
                $key = $type . '|' . $name;
                if (!isset($groups[$key])) {
                    $groups[$key] = (object) [
                        'grouptype' => $type,
                        'groupname' => \core_text::substr($name, 0, 255),
                        'sortorder' => 0,
                        'numquestions' => 0,
                        'numcorrect' => 0,
                        'earned' => 0.0,
                        'possible' => 0.0,
                        'pct' => 0.0,
                        'band' => '',
                    ];
                }
                $g = $groups[$key];
                $g->numquestions++;
                $g->numcorrect += $q->status === 'correct' ? 1 : 0;
                $g->earned += $q->mark;
                $g->possible += $q->maxmark;
            }
        }

        // Sort: categories and skills by name, levels Basic -> Intermediate -> Advanced.
        $groups = array_values($groups);
        usort($groups, function($a, $b) {
            if ($a->grouptype !== $b->grouptype) {
                return strcmp($a->grouptype, $b->grouptype);
            }
            if ($a->grouptype === 'level') {
                return (self::LEVEL_ORDER[$a->groupname] ?? 99) <=> (self::LEVEL_ORDER[$b->groupname] ?? 99);
            }
            return strnatcasecmp($a->groupname, $b->groupname);
        });
        foreach ($groups as $i => $g) {
            $g->sortorder = $i;
            $g->pct = $g->possible > 0 ? round($g->earned / $g->possible * 100, 2) : 0.0;
            $g->band = self::band($g->pct);
        }
        return $groups;
    }
}
