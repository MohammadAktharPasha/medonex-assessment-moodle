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

namespace quizaccess_medonexflags\task;

use quizaccess_medonexflags\helper;

/**
 * Nightly: delete flagged events and snapshots older than the retention period.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cleanup_snapshots extends \core\task\scheduled_task {

    /**
     * Task name.
     *
     * @return string
     */
    public function get_name() {
        return get_string('taskcleanup', 'quizaccess_medonexflags');
    }

    /**
     * Run the clean-up.
     */
    public function execute() {
        $days = (int)get_config('quizaccess_medonexflags', 'retentiondays');
        if ($days <= 0) {
            mtrace('quizaccess_medonexflags: retention disabled (0 days), nothing deleted.');
            return;
        }
        $cutoff = time() - $days * DAYSECS;
        $n = helper::delete_events('timecreated < ?', [$cutoff]);
        mtrace("quizaccess_medonexflags: deleted $n flagged events older than $days days.");
    }
}
