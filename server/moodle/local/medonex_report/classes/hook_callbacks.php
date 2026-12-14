<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report;

use html_writer;
use local_medonex_report\output\helper;
use moodle_url;

/**
 * Hook callbacks.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {

    /**
     * On the quiz page and the attempt review page, show the candidate's own results
     * for this exam with a "Download my report (PDF)" button.
     *
     * @param \core\hook\output\after_standard_main_region_html_generation $hook
     */
    public static function after_main_region(\core\hook\output\after_standard_main_region_html_generation $hook): void {
        global $PAGE, $DB, $USER, $OUTPUT;

        try {
            // Note: empty($PAGE->cm) is always true (magic property), so read it into a variable first.
            $cm = $PAGE->cm;
            if (!in_array($PAGE->pagetype, ['mod-quiz-view', 'mod-quiz-review']) || !$cm
                    || !isloggedin() || isguestuser()) {
                return;
            }
            if (!has_capability('local/medonex_report:viewown', \context_system::instance())) {
                return;
            }
            $results = $DB->get_records('local_medonex_result',
                    ['quizid' => $cm->instance, 'userid' => $USER->id], 'timefinish DESC');
            if (!$results) {
                return;
            }

            $plugin = 'local_medonex_report';
            $rows = '';
            foreach ($results as $r) {
                $rows .= html_writer::div(
                    html_writer::span(helper::date((int) $r->timefinish), 'me-3') .
                    html_writer::span(helper::pct($r->scorepct), 'fw-bold me-2') .
                    helper::badge('outcome', $r->outcome) . ' ' . helper::badge('band', $r->band) .
                    html_writer::link(new moodle_url('/local/medonex_report/download.php', ['id' => $r->id]),
                        $OUTPUT->pix_icon('f/pdf', '') . ' ' . get_string('downloadmine', $plugin),
                        ['class' => 'btn btn-primary btn-sm ms-3']),
                    'd-flex flex-wrap align-items-center gap-1 mb-2');
            }
            $box = html_writer::div(
                html_writer::tag('h4', get_string('yourresult', $plugin), ['class' => 'h5 mb-3']) . $rows .
                html_writer::link(new moodle_url('/local/medonex_report/my.php'), get_string('allmyresults', $plugin),
                    ['class' => 'small']),
                'card card-body mt-4 mb-3 border-primary', ['id' => 'local-medonex-report-myresult']);
            $hook->add_html($box);
        } catch (\Throwable $e) {
            debugging('local_medonex_report: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }
}
