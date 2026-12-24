<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace theme_medonex\output;

use context_course;
use context_system;
use core_course_category;
use moodle_url;
use renderable;
use renderer_base;
use templatable;

/**
 * Data for the Medonex home page (Dashboard and Site home).
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class home implements renderable, templatable {

    /** @var int How far ahead upcoming activities are loaded (the range menu filters within this). */
    const LOOKAHEAD_DAYS = 90;

    /** @var int How many recent test results the Dashboard lists. */
    const RESULTS_LIMIT = 10;

    /** @var string 'home' (my courses) or 'dashboard' (my results and analytics). */
    protected $mode;

    /**
     * Constructor.
     *
     * @param string $mode 'home' or 'dashboard'
     */
    public function __construct(string $mode = 'home') {
        $this->mode = $mode === 'dashboard' ? 'dashboard' : 'home';
    }

    /**
     * Plain text for a Mustache {{ }} slot: format, then undo any stored HTML entities
     * (names saved as "&amp;" would otherwise show literally).
     *
     * @param string $text
     * @param array $options format_string options
     * @return string
     */
    protected static function plain(string $text, array $options = []): string {
        $options['escape'] = false;
        return html_entity_decode(format_string($text, true, $options), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Build the template data.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        global $USER;

        $courses = $this->get_courses();
        $categories = [];
        foreach ($courses as $c) {
            $categories[$c['categoryid']] = ['id' => $c['categoryid'], 'name' => $c['category']];
        }
        uasort($categories, fn($a, $b) => strcasecmp($a['name'], $b['name']));

        $isdashboard = $this->mode === 'dashboard';
        $activities = $isdashboard ? $this->get_activities() : [];
        $syscontext = context_system::instance();
        // Admins and report managers get a site-wide Dashboard; everyone else their own.
        $isadmin = $isdashboard && (is_siteadmin() || has_any_capability(
            ['moodle/site:config', 'local/medonex_report:viewall'], $syscontext));
        $performance = [];
        if ($isadmin) {
            $performance = $this->get_site_overview();
        } else if ($isdashboard) {
            $performance = $this->get_performance($courses);
        }
        $cancreate = has_capability('moodle/course:create', $syscontext);
        $canmanage = $cancreate || has_capability('moodle/category:manage', $syscontext);
        $defaultcat = core_course_category::get_default();

        $total = count($courses);
        return $performance + [
            'ishome' => !$isdashboard,
            'isdashboard' => $isdashboard,
            'isadmin' => $isadmin,
            'iscandidate' => $isdashboard && !$isadmin,
            'welcome' => get_string('welcomeback', 'theme_medonex',
                trim($USER->firstname) !== '' ? trim($USER->firstname) : fullname($USER)),
            'welcomesub' => get_string($isadmin ? 'admindashboardsub' : ($isdashboard ? 'dashboardsub' : 'homesub'), 'theme_medonex'),
            'courses' => array_values($courses),
            'hascourses' => $total > 0,
            'total' => $total,
            'counttext' => $total === 1 ? get_string('onecourse', 'theme_medonex')
                : get_string('ncourses', 'theme_medonex', $total),
            'categories' => array_values($categories),
            // With a single category the label and filter say nothing, so they are hidden.
            'showcategories' => count($categories) > 1,
            'canmanage' => $canmanage,
            'cancreate' => $cancreate,
            'manageurl' => (new moodle_url('/course/management.php'))->out(false),
            'createurl' => (new moodle_url('/course/edit.php', ['category' => $defaultcat ? $defaultcat->id : 1]))->out(false),
            'activities' => $activities,
            'hasactivities' => !empty($activities),
        ];
    }

    /**
     * Courses the user is enrolled in, as card data.
     *
     * @return array
     */
    protected function get_courses(): array {
        global $USER;

        $records = enrol_get_my_courses(['category', 'fullname', 'shortname', 'visible', 'enablecompletion'],
            'fullname ASC');
        $cards = [];
        foreach ($records as $course) {
            $context = context_course::instance($course->id);
            $category = core_course_category::get($course->category, IGNORE_MISSING, true);
            $catname = $category ? self::plain($category->name, ['context' => $category->get_context()]) : '';
            $name = self::plain($course->fullname, ['context' => $context]);

            $progress = \core_completion\progress::get_course_progress_percentage($course, $USER->id);
            $percent = is_null($progress) ? null : (int) floor($progress);

            $menu = $this->get_course_menu($course->id, $context);

            $cards[$course->id] = [
                'id' => $course->id,
                'name' => $name,
                'searchname' => \core_text::strtolower($name . ' ' . $course->shortname),
                'category' => $catname,
                'categoryid' => (int) $course->category,
                'url' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                'icon' => $this->course_icon($course->fullname),
                'hasprogress' => !is_null($percent),
                'progress' => $percent ?? -1,
                'progresstext' => is_null($percent) ? '' : get_string('percentcomplete', 'theme_medonex', $percent),
                'progresslabel' => get_string('progressin', 'theme_medonex', $name),
                'complete' => $percent === 100,
                'actionslabel' => get_string('actionsfor', 'theme_medonex', $name),
                'openlabel' => get_string('opencoursex', 'theme_medonex', $name),
                'menu' => $menu,
                'hasmenu' => !empty($menu),
                'hidden' => empty($course->visible),
            ];
        }
        return $cards;
    }

    /**
     * Site-wide numbers for the admin Dashboard: candidates, enrolments,
     * tests completed, scores, per-course figures and the latest attempts.
     *
     * @return array template data
     */
    protected function get_site_overview(): array {
        global $CFG, $DB;

        $finished = \mod_quiz\quiz_attempt::FINISHED;
        $fmt = fn($v) => is_null($v) ? '–' : format_float((float) $v, 1, true, true) . '%';
        // Site admins are staff, not candidates: keep them out of every count.
        $admins = implode(',', array_map('intval', explode(',', $CFG->siteadmins))) ?: '0';

        // Totals.
        $coursecount = $DB->count_records_select('course', 'id <> ?', [SITEID]);
        $enrol = $DB->get_record_sql(
            "SELECT COUNT(DISTINCT ue.userid) AS people, COUNT(ue.id) AS enrolments
               FROM {user_enrolments} ue
               JOIN {enrol} e ON e.id = ue.enrolid
               JOIN {user} u ON u.id = ue.userid AND u.deleted = 0 AND u.id NOT IN ($admins)");
        $quizcount = $DB->count_records('quiz');
        $att = $DB->get_record_sql(
            "SELECT COUNT(qa.id) AS attempts, COUNT(DISTINCT qa.userid) AS people,
                    AVG(CASE WHEN q.sumgrades > 0 THEN qa.sumgrades / q.sumgrades * 100 END) AS average
               FROM {quiz_attempts} qa
               JOIN {quiz} q ON q.id = qa.quiz
               JOIN {user} u ON u.id = qa.userid AND u.deleted = 0 AND u.id NOT IN ($admins)
              WHERE qa.preview = 0 AND qa.state = ?", [$finished]);
        $inprogress = $DB->count_records_select('quiz_attempts', "preview = 0 AND state = ?",
            [\mod_quiz\quiz_attempt::IN_PROGRESS]);

        // Pass / fail per attempt needs each test's pass mark.
        $passsql = "SELECT COUNT(qa.id) AS judged,
                           SUM(CASE WHEN qa.sumgrades / q.sumgrades * q.grade >= gi.gradepass THEN 1 ELSE 0 END) AS passed
                      FROM {quiz_attempts} qa
                      JOIN {quiz} q ON q.id = qa.quiz AND q.sumgrades > 0
                      JOIN {user} u ON u.id = qa.userid AND u.deleted = 0 AND u.id NOT IN ($admins)
                      JOIN {grade_items} gi ON gi.itemtype = 'mod' AND gi.itemmodule = 'quiz'
                           AND gi.iteminstance = q.id AND gi.itemnumber = 0 AND gi.gradepass > 0
                     WHERE qa.preview = 0 AND qa.state = ?";
        $pass = $DB->get_record_sql($passsql, [$finished]);
        $passrate = !empty($pass->judged) ? $pass->passed / $pass->judged * 100 : null;

        // Per-course figures.
        $courses = $DB->get_records_select('course', 'id <> ?', [SITEID], 'fullname ASC', 'id, fullname, visible');
        $enrolled = $DB->get_records_sql_menu(
            "SELECT e.courseid, COUNT(DISTINCT ue.userid)
               FROM {user_enrolments} ue
               JOIN {enrol} e ON e.id = ue.enrolid
               JOIN {user} u ON u.id = ue.userid AND u.deleted = 0 AND u.id NOT IN ($admins)
           GROUP BY e.courseid");
        $tests = $DB->get_records_sql_menu("SELECT course, COUNT(id) FROM {quiz} GROUP BY course");
        $bycourse = $DB->get_records_sql(
            "SELECT q.course, COUNT(qa.id) AS attempts, COUNT(DISTINCT qa.userid) AS people,
                    AVG(CASE WHEN q.sumgrades > 0 THEN qa.sumgrades / q.sumgrades * 100 END) AS average
               FROM {quiz_attempts} qa
               JOIN {quiz} q ON q.id = qa.quiz
               JOIN {user} u ON u.id = qa.userid AND u.deleted = 0 AND u.id NOT IN ($admins)
              WHERE qa.preview = 0 AND qa.state = ?
           GROUP BY q.course", [$finished]);
        $passbycourse = $DB->get_records_sql(
            str_replace('SELECT COUNT(qa.id) AS judged', 'SELECT q.course, COUNT(qa.id) AS judged', $passsql)
            . ' GROUP BY q.course', [$finished]);

        $coursestats = [];
        foreach ($courses as $course) {
            $ctx = context_course::instance($course->id);
            $b = $bycourse[$course->id] ?? null;
            $p = $passbycourse[$course->id] ?? null;
            $rate = ($p && $p->judged) ? $p->passed / $p->judged * 100 : null;
            $coursestats[] = [
                'name' => self::plain($course->fullname, ['context' => $ctx]),
                'url' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                'hidden' => empty($course->visible),
                'enrolled' => (int) ($enrolled[$course->id] ?? 0),
                'tests' => (int) ($tests[$course->id] ?? 0),
                'attempts' => $b ? (int) $b->attempts : 0,
                'people' => $b ? (int) $b->people : 0,
                'average' => $fmt($b->average ?? null),
                'passrate' => $fmt($rate),
                'gradesurl' => (new moodle_url('/grade/report/grader/index.php', ['id' => $course->id]))->out(false),
                'participantsurl' => (new moodle_url('/user/index.php', ['id' => $course->id]))->out(false),
            ];
        }

        // Latest finished attempts across all candidates.
        $userfields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
        $recent = $DB->get_records_sql(
            "SELECT qa.id, qa.userid, qa.timefinish, qa.sumgrades, q.id AS quizid, q.name AS quizname,
                    q.sumgrades AS maxgrade, q.grade, q.course, c.fullname AS coursename,
                    gi.gradepass, $userfields
               FROM {quiz_attempts} qa
               JOIN {quiz} q ON q.id = qa.quiz
               JOIN {course} c ON c.id = q.course
               JOIN {user} u ON u.id = qa.userid AND u.deleted = 0 AND u.id NOT IN ($admins)
          LEFT JOIN {grade_items} gi ON gi.itemtype = 'mod' AND gi.itemmodule = 'quiz'
                    AND gi.iteminstance = q.id AND gi.itemnumber = 0
              WHERE qa.preview = 0 AND qa.state = ?
           ORDER BY qa.timefinish DESC", [$finished], 0, self::RESULTS_LIMIT);

        $reports = [];
        if ($recent && $DB->get_manager()->table_exists('local_medonex_result')
                && has_capability('local/medonex_report:viewall', context_system::instance())) {
            $reports = $DB->get_records_list('local_medonex_result', 'attemptid', array_keys($recent), '', 'attemptid, id');
        }

        $rows = [];
        foreach ($recent as $a) {
            $ctx = context_course::instance($a->course);
            $percent = ($a->maxgrade > 0 && !is_null($a->sumgrades))
                ? round($a->sumgrades / $a->maxgrade * 100, 1) : null;
            $result = null;
            if (!is_null($percent) && (float) $a->gradepass > 0) {
                $result = ($a->sumgrades / $a->maxgrade * $a->grade) >= (float) $a->gradepass;
            }
            $rows[] = [
                'candidate' => fullname($a),
                'candidateurl' => (new moodle_url('/user/view.php', ['id' => $a->userid, 'course' => $a->course]))->out(false),
                'test' => self::plain($a->quizname, ['context' => $ctx]),
                'course' => self::plain($a->coursename, ['context' => $ctx]),
                'date' => userdate($a->timefinish, get_string('strftimedatefullshort', 'core_langconfig')),
                'hasscore' => !is_null($percent),
                'score' => is_null($percent) ? '' : format_float($percent, 1, true, true) . '%',
                'scorevalue' => is_null($percent) ? 0 : (int) round($percent),
                'ispassed' => $result === true,
                'isfailed' => $result === false,
                'noresult' => is_null($result),
                'url' => isset($reports[$a->id])
                    ? (new moodle_url('/local/medonex_report/attempt.php', ['id' => $reports[$a->id]->id]))->out(false)
                    : (new moodle_url('/mod/quiz/review.php', ['attempt' => $a->id]))->out(false),
                'linklabel' => get_string(isset($reports[$a->id]) ? 'viewreport' : 'reviewattempt', 'theme_medonex'),
                'linkicon' => 'fa-arrow-right',
            ];
        }

        $syscontext = context_system::instance();
        $links = [];
        $link = function(string $str, string $path, string $icon) use (&$links) {
            $links[] = ['label' => get_string($str, 'theme_medonex'), 'icon' => $icon,
                'url' => (new moodle_url($path))->out(false)];
        };
        if (file_exists($CFG->dirroot . '/local/medonex_report/index.php')
                && has_capability('local/medonex_report:viewall', $syscontext)) {
            $link('allcandidatereports', '/local/medonex_report/index.php', 'fa-file-lines');
        }
        if (has_capability('moodle/user:update', $syscontext)) {
            $link('manageusers', '/admin/user.php', 'fa-users');
        }
        if (has_capability('moodle/category:manage', $syscontext)) {
            $link('managecourses', '/course/management.php', 'fa-book-open');
        }
        if (has_capability('moodle/site:config', $syscontext)) {
            $link('sitereports', '/admin/category.php?category=reports', 'fa-chart-column');
        }

        return [
            'kpis' => [
                ['icon' => 'fa-users', 'value' => (int) $enrol->people,
                    'label' => get_string('kpicandidates', 'theme_medonex'),
                    'hint' => get_string('kpicandidateshint', 'theme_medonex',
                        array_sum(array_column($coursestats, 'enrolled')))],
                ['icon' => 'fa-book-open', 'value' => $coursecount,
                    'label' => get_string('kpisitecourses', 'theme_medonex'),
                    'hint' => get_string('kpisitecourseshint', 'theme_medonex', $quizcount)],
                ['icon' => 'fa-clipboard-check', 'value' => (int) $att->attempts,
                    'label' => get_string('kpicompleted', 'theme_medonex'),
                    'hint' => get_string('kpicompletedhint', 'theme_medonex',
                        ['people' => (int) $att->people, 'open' => $inprogress])],
                ['icon' => 'fa-chart-line', 'value' => $fmt($att->average),
                    'label' => get_string('kpiaverage', 'theme_medonex'),
                    'hint' => get_string('kpipassrate', 'theme_medonex', $fmt($passrate))],
            ],
            'results' => $rows,
            'hasresults' => !empty($rows),
            'quicklinks' => $links,
            'hasquicklinks' => !empty($links),
            'coursestats' => $coursestats,
            'hascoursestats' => !empty($coursestats),
        ];
    }

    /**
     * The user's own results and analytics for the Dashboard.
     *
     * Only the logged-in user's finished attempts in courses they are enrolled in.
     * Scores are shown only where the test's review settings let the user see marks.
     *
     * @param array $courses card data from get_courses(), keyed by course id
     * @return array template data
     */
    protected function get_performance(array $courses): array {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/mod/quiz/locallib.php');

        $completed = 0;
        $progressrows = [];
        foreach ($courses as $c) {
            if ($c['complete']) {
                $completed++;
            }
            $progressrows[] = [
                'name' => $c['name'],
                'url' => $c['url'],
                'hasprogress' => $c['hasprogress'],
                'progress' => max(0, $c['progress']),
                'progresstext' => $c['progresstext'],
                'progresslabel' => $c['progresslabel'],
            ];
        }

        $attempts = [];
        if ($courses) {
            [$insql, $params] = $DB->get_in_or_equal(array_keys($courses), SQL_PARAMS_NAMED, 'c');
            $params['userid'] = $USER->id;
            $params['state'] = \mod_quiz\quiz_attempt::FINISHED;
            $attempts = $DB->get_records_sql(
                "SELECT qa.*
                   FROM {quiz_attempts} qa
                   JOIN {quiz} q ON q.id = qa.quiz
                  WHERE qa.userid = :userid AND qa.preview = 0 AND qa.state = :state
                        AND q.course $insql
               ORDER BY qa.timefinish DESC", $params);
        }

        $quizzes = [];
        $gradepass = [];
        if ($attempts) {
            $quizids = array_unique(array_map(fn($a) => (int) $a->quiz, $attempts));
            $quizzes = $DB->get_records_list('quiz', 'id', $quizids);
            [$qsql, $qparams] = $DB->get_in_or_equal($quizids, SQL_PARAMS_NAMED, 'q');
            $gradepass = $DB->get_records_sql_menu(
                "SELECT iteminstance, gradepass
                   FROM {grade_items}
                  WHERE itemtype = 'mod' AND itemmodule = 'quiz' AND itemnumber = 0
                        AND iteminstance $qsql", $qparams);
        }

        // Candidates get their Medonex report (wrong / unanswered questions only), never the
        // attempt review page, which would show every question.
        $reports = [];
        if ($attempts && $DB->get_manager()->table_exists('local_medonex_result')
                && has_capability('local/medonex_report:viewown', context_system::instance())) {
            $reports = $DB->get_records_menu('local_medonex_result', ['userid' => $USER->id], '', 'attemptid, id');
        }

        $rows = [];
        $scores = [];
        $passed = 0;
        $judged = 0;
        $testsdone = [];
        foreach ($attempts as $attempt) {
            $quiz = $quizzes[$attempt->quiz] ?? null;
            if (!$quiz) {
                continue;
            }
            $testsdone[$quiz->id] = true;

            // Respect the test's "review options": are marks visible to the user right now?
            $options = \mod_quiz\question\display_options::make_from_quiz($quiz, quiz_attempt_state($quiz, $attempt));
            $canseemarks = $options->marks >= \question_display_options::MARK_AND_MAX
                && $quiz->sumgrades > 0 && !is_null($attempt->sumgrades);

            $percent = null;
            $result = null;
            if ($canseemarks) {
                $percent = round($attempt->sumgrades / $quiz->sumgrades * 100, 1);
                $scores[] = $percent;
                $pass = (float) ($gradepass[$quiz->id] ?? 0);
                if ($pass > 0) {
                    $judged++;
                    $result = ($attempt->sumgrades / $quiz->sumgrades * $quiz->grade) >= $pass;
                    if ($result) {
                        $passed++;
                    }
                }
            }

            if (count($rows) < self::RESULTS_LIMIT) {
                $coursectx = context_course::instance($quiz->course);
                $rows[] = [
                    'test' => self::plain($quiz->name, ['context' => $coursectx]),
                    'course' => $courses[$quiz->course]['name'] ?? '',
                    'date' => userdate($attempt->timefinish, get_string('strftimedatefullshort', 'core_langconfig')),
                    'hasscore' => !is_null($percent),
                    'score' => is_null($percent) ? '' : format_float($percent, 1, true, true) . '%',
                    'scorevalue' => is_null($percent) ? 0 : (int) round($percent),
                    'ispassed' => $result === true,
                    'isfailed' => $result === false,
                    'noresult' => is_null($result),
                    'url' => isset($reports[$attempt->id])
                        ? (new moodle_url('/local/medonex_report/download.php', ['id' => $reports[$attempt->id]]))->out(false)
                        : '',
                    'linklabel' => get_string('downloadreport', 'theme_medonex'),
                    'linkicon' => 'fa-file-pdf',
                ];
            }
        }

        $average = $scores ? array_sum($scores) / count($scores) : null;
        $best = $scores ? max($scores) : null;
        $fmt = fn($v) => is_null($v) ? '–' : format_float($v, 1, true, true) . '%';

        $syscontext = context_system::instance();
        $hasreports = file_exists($CFG->dirroot . '/local/medonex_report/my.php');
        $myresultsurl = '';
        $allreportsurl = '';
        if ($hasreports && has_capability('local/medonex_report:viewall', $syscontext)) {
            $allreportsurl = (new moodle_url('/local/medonex_report/index.php'))->out(false);
        } else if ($hasreports && has_capability('local/medonex_report:viewown', $syscontext)) {
            $myresultsurl = (new moodle_url('/local/medonex_report/my.php'))->out(false);
        }

        return [
            'kpis' => [
                ['icon' => 'fa-book-open', 'value' => count($courses),
                    'label' => get_string('kpicourses', 'theme_medonex'),
                    'hint' => get_string('kpicourseshint', 'theme_medonex', $completed)],
                ['icon' => 'fa-clipboard-check', 'value' => count($testsdone),
                    'label' => get_string('kpitests', 'theme_medonex'),
                    'hint' => get_string('kpitestshint', 'theme_medonex', count($attempts))],
                ['icon' => 'fa-chart-line', 'value' => $fmt($average),
                    'label' => get_string('kpiaverage', 'theme_medonex'),
                    'hint' => get_string('kpiaveragehint', 'theme_medonex', $fmt($best))],
                ['icon' => 'fa-award', 'value' => $judged ? $passed . ' / ' . $judged : '–',
                    'label' => get_string('kpipassed', 'theme_medonex'),
                    'hint' => get_string('kpipassedhint', 'theme_medonex')],
            ],
            'results' => $rows,
            'hasresults' => !empty($rows),
            'moreresults' => count($attempts) > count($rows),
            'myresultsurl' => $myresultsurl,
            'allreportsurl' => $allreportsurl,
            'progressrows' => $progressrows,
            'hasprogressrows' => !empty($progressrows),
        ];
    }

    /**
     * The "⋮" menu for one course, depending on what the user may do there.
     *
     * @param int $courseid
     * @param \context $context
     * @return array
     */
    protected function get_course_menu(int $courseid, \context $context): array {
        $menu = [];
        $add = function(string $str, string $path, array $params) use (&$menu) {
            $menu[] = [
                'label' => get_string($str, 'theme_medonex'),
                'url' => (new moodle_url($path, $params))->out(false),
            ];
        };
        if (has_capability('moodle/course:update', $context)) {
            $add('editcoursesettings', '/course/edit.php', ['id' => $courseid]);
        }
        if (has_capability('moodle/course:enrolreview', $context)) {
            $add('manageenrolments', '/user/index.php', ['id' => $courseid]);
        }
        if (has_capability('moodle/grade:viewall', $context)) {
            $add('viewgradebook', '/grade/report/grader/index.php', ['id' => $courseid]);
        } else if (has_capability('moodle/grade:view', $context)) {
            $add('viewmygrades', '/grade/report/user/index.php', ['id' => $courseid]);
        }
        if (has_capability('report/progress:view', $context)) {
            $add('completionreport', '/report/progress/index.php', ['course' => $courseid]);
        }
        return $menu;
    }

    /**
     * Pick an icon for a course from words in its name.
     *
     * @param string $name
     * @return string Font Awesome icon class
     */
    protected function course_icon(string $name): string {
        $map = [
            '/clinic|complian|safety|policy/i' => 'fa-shield-halved',
            '/nurs|\bRN\b|medic|health|patient|care/i' => 'fa-stethoscope',
            '/master/i' => 'fa-brain',
            '/prompt|writing|communicat/i' => 'fa-message',
        ];
        foreach ($map as $pattern => $icon) {
            if (preg_match($pattern, $name)) {
                return $icon;
            }
        }
        return 'fa-graduation-cap';
    }

    /**
     * Upcoming action events (deadlines) from the Moodle timeline.
     *
     * @return array
     */
    protected function get_activities(): array {
        $now = time();
        $today = usergetmidnight($now);
        $events = \core_calendar\local\api::get_action_events_by_timesort(
            $today, $now + self::LOOKAHEAD_DAYS * DAYSECS, null, 50, true);

        $rows = [];
        foreach ($events as $event) {
            $time = $event->get_times()->get_sort_time()->getTimestamp();
            if ($time < $now) {
                continue;
            }
            $days = (int) floor((usergetmidnight($time) - $today) / DAYSECS);
            if ($days <= 0) {
                $when = get_string('today', 'theme_medonex');
            } else if ($days === 1) {
                $when = get_string('tomorrow', 'theme_medonex');
            } else {
                $when = get_string('indays', 'theme_medonex', $days);
            }

            $component = (string) $event->get_component();
            [$typelabel, $icon] = $this->event_type($component);

            $course = $event->get_course();
            $coursename = '';
            if ($course) {
                $coursename = self::plain($course->get('fullname'),
                    ['context' => context_course::instance($course->get('id'))]);
            }
            $meta = $coursename ? $typelabel . ' · ' . $coursename : $typelabel;

            $action = $event->get_action();
            $url = $action && $action->get_url() ? $action->get_url()->out(false) : '';

            $rows[] = [
                'name' => self::plain($event->get_name()),
                'url' => $url,
                'meta' => $meta,
                'icon' => $icon,
                'when' => $when,
                'time' => userdate($time, get_string('strftimetime', 'core_langconfig')),
                'days' => max(0, $days),
                'urgent' => $days <= 3,
            ];
        }
        return $rows;
    }

    /**
     * Label and icon for an event's activity type.
     *
     * @param string $component e.g. mod_quiz
     * @return array [label, icon class]
     */
    protected function event_type(string $component): array {
        switch ($component) {
            case 'mod_quiz':
                return [get_string('assessmentdeadline', 'theme_medonex'), 'fa-clipboard-check'];
            case 'mod_assign':
                return [get_string('assignmentdue', 'theme_medonex'), 'fa-file-pen'];
            case 'mod_lesson':
            case 'mod_scorm':
            case 'mod_h5pactivity':
                return [get_string('activitydue', 'theme_medonex'), 'fa-graduation-cap'];
            case 'mod_bigbluebuttonbn':
            case 'mod_zoom':
                return [get_string('activitydue', 'theme_medonex'), 'fa-chalkboard-user'];
            default:
                return [get_string('activitydue', 'theme_medonex'), 'fa-calendar-day'];
        }
    }
}
