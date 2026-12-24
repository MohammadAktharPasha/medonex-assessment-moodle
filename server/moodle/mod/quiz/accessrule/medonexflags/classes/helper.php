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

namespace quizaccess_medonexflags;

/**
 * Shared rules: flag types, sensitivity thresholds, integrity rating and clean-up.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class helper {

    /** @var string Head turned away for too long. */
    const FLAG_LOOKAWAY = 'lookaway';
    /** @var string No face in the camera. */
    const FLAG_NOFACE = 'noface';
    /** @var string Two or more faces in the camera. */
    const FLAG_MULTIFACE = 'multiface';
    /** @var string Camera denied, unplugged, stopped or blocked. */
    const FLAG_CAMERASTOPPED = 'camerastopped';
    /** @var string A mobile phone is visible in the camera. */
    const FLAG_PHONE = 'phone';

    /** @var int Maximum flagged events (and snapshots) stored per attempt. */
    const MAX_EVENTS_PER_ATTEMPT = 100;
    /** @var int Minimum seconds between two events of the same type in one attempt. */
    const COOLDOWN_SECONDS = 20;
    /** @var int Maximum accepted snapshot size in bytes. */
    const MAX_IMAGE_BYTES = 400000;
    /** @var string File area for snapshots. */
    const FILEAREA = 'snapshot';

    /**
     * All known flag types.
     *
     * @return string[]
     */
    public static function flag_types(): array {
        return [self::FLAG_LOOKAWAY, self::FLAG_NOFACE, self::FLAG_MULTIFACE, self::FLAG_PHONE, self::FLAG_CAMERASTOPPED];
    }

    /**
     * Sensitivity choices for the quiz settings form.
     *
     * @return array
     */
    public static function sensitivity_options(): array {
        return [
            'low' => get_string('sensitivity_low', 'quizaccess_medonexflags'),
            'medium' => get_string('sensitivity_medium', 'quizaccess_medonexflags'),
            'high' => get_string('sensitivity_high', 'quizaccess_medonexflags'),
        ];
    }

    /**
     * Detection thresholds sent to the browser.
     *
     * yaw/pitch are degrees of head turn; the *ms values are how long the
     * behaviour must last before it is flagged.
     *
     * @param string $sensitivity low|medium|high
     * @return array
     */
    public static function thresholds(string $sensitivity): array {
        $presets = [
            'low' => ['yaw' => 40, 'pitch' => 35, 'lookawayms' => 5000, 'nofacems' => 5000, 'multifacems' => 2000],
            'medium' => ['yaw' => 30, 'pitch' => 25, 'lookawayms' => 3000, 'nofacems' => 3000, 'multifacems' => 1000],
            'high' => ['yaw' => 22, 'pitch' => 18, 'lookawayms' => 2000, 'nofacems' => 2000, 'multifacems' => 1000],
        ];
        $t = $presets[$sensitivity] ?? $presets['medium'];
        $t['camerams'] = 3000;
        // Phone: checked about once a second; seen in 2 checks in a row with at least 50% confidence.
        $t['phonescore'] = ['low' => 0.6, 'medium' => 0.5, 'high' => 0.4][$sensitivity] ?? 0.5;
        $t['phonehits'] = 2;
        $t['phoneintervalms'] = 1000;
        $t['cooldownms'] = self::COOLDOWN_SECONDS * 1000;
        return $t;
    }

    /**
     * Per-quiz settings, or null if the quiz does not use this rule.
     *
     * @param int $quizid
     * @return \stdClass|null
     */
    public static function get_quiz_settings(int $quizid): ?\stdClass {
        global $DB;
        $rec = $DB->get_record('quizaccess_medonexflags', ['quizid' => $quizid]);
        return ($rec && $rec->enabled) ? $rec : null;
    }

    /**
     * Count events per flag type, plus total and longest look-away.
     *
     * @param \stdClass[] $events
     * @return array
     */
    public static function summarise(array $events): array {
        $counts = array_fill_keys(self::flag_types(), 0);
        $longestlookaway = 0;
        foreach ($events as $e) {
            if (isset($counts[$e->flagtype])) {
                $counts[$e->flagtype]++;
            }
            if ($e->flagtype === self::FLAG_LOOKAWAY) {
                $longestlookaway = max($longestlookaway, (int)$e->duration);
            }
        }
        return [
            'counts' => $counts,
            'total' => array_sum($counts),
            'longestlookaway' => $longestlookaway,
        ];
    }

    /**
     * Integrity rating. Evidence for a human, never an automatic penalty.
     *
     * red: any multiple faces, phone or camera stopped, or 10+ flags.
     * amber: 3-9 flags, or any single look-away longer than 15 s.
     * green: otherwise.
     *
     * @param array $summary from summarise()
     * @return string green|amber|red
     */
    public static function rating(array $summary): string {
        $c = $summary['counts'];
        if ($c[self::FLAG_MULTIFACE] > 0 || $c[self::FLAG_PHONE] > 0 || $c[self::FLAG_CAMERASTOPPED] > 0 || $summary['total'] >= 10) {
            return 'red';
        }
        if ($summary['total'] >= 3 || $summary['longestlookaway'] > 15) {
            return 'amber';
        }
        return 'green';
    }

    /**
     * HTML badge for a rating.
     *
     * @param string $rating
     * @return string
     */
    public static function rating_badge(string $rating): string {
        $classes = ['green' => 'bg-success', 'amber' => 'bg-warning text-dark', 'red' => 'bg-danger'];
        return \html_writer::span(get_string('rating_' . $rating, 'quizaccess_medonexflags'),
            'badge ' . ($classes[$rating] ?? 'bg-secondary') . ' medonexflags-rating');
    }

    /**
     * URL of an event's snapshot.
     *
     * @param \context $context module context
     * @param int $eventid
     * @return \moodle_url
     */
    public static function snapshot_url(\context $context, int $eventid): \moodle_url {
        return \moodle_url::make_pluginfile_url($context->id, 'quizaccess_medonexflags', self::FILEAREA,
            $eventid, '/', 'snapshot.jpg');
    }

    /**
     * Delete events (and their snapshot files) matching a condition.
     *
     * @param string $select SQL WHERE fragment on quizaccess_medonexflags_ev
     * @param array $params
     * @return int number of events deleted
     */
    public static function delete_events(string $select, array $params): int {
        global $DB;
        $fs = get_file_storage();
        $events = $DB->get_records_select('quizaccess_medonexflags_ev', $select, $params, '', 'id, quizid');
        $contexts = [];
        foreach ($events as $e) {
            if (!array_key_exists($e->quizid, $contexts)) {
                $cm = get_coursemodule_from_instance('quiz', $e->quizid, 0, false, IGNORE_MISSING);
                $contexts[$e->quizid] = $cm ? \context_module::instance($cm->id, IGNORE_MISSING) : null;
            }
            if ($contexts[$e->quizid]) {
                $fs->delete_area_files($contexts[$e->quizid]->id, 'quizaccess_medonexflags', self::FILEAREA, $e->id);
            }
        }
        if ($events) {
            $DB->delete_records_list('quizaccess_medonexflags_ev', 'id', array_keys($events));
        }
        return count($events);
    }
}
