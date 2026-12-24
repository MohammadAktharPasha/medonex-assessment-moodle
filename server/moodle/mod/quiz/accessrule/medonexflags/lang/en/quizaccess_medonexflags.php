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
 * English strings for quizaccess_medonexflags.
 *
 * @package    quizaccess_medonexflags
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Webcam flag proctoring';
$string['medonexflags:viewreport'] = 'View webcam flag report and snapshots';
$string['medonexflags:review'] = 'Mark webcam flags as reviewed';

// Quiz settings.
$string['enabled'] = 'Webcam flag proctoring';
$string['enabled_help'] = 'If enabled, the student\'s webcam is watched in their browser during the attempt. A snapshot is saved only when unusual behaviour is detected: looking away, no face, more than one face, or the camera being stopped. No video is recorded. Teachers review the snapshots; grades are never changed automatically.';
$string['sensitivity'] = 'Flag sensitivity';
$string['sensitivity_help'] = 'Low: head turned more than 40° (or 35° up/down) for 5 seconds, no face for 5 seconds.<br>Medium: 30° (25° up/down) for 3 seconds, no face for 3 seconds.<br>High: 22° (18° up/down) for 2 seconds, no face for 2 seconds.<br>More than one face is flagged after 1–2 seconds at every level.';
$string['sensitivity_low'] = 'Low (fewer false alarms)';
$string['sensitivity_medium'] = 'Medium (recommended)';
$string['sensitivity_high'] = 'High (strictest)';

$string['detectphone'] = 'Detect phones';
$string['detectphone_help'] = 'Also look for a mobile phone in the camera picture (checked about once a second). A phone must be seen in two checks in a row before it is flagged. Phones out of the camera view, for example on the lap, cannot be seen. Objects such as remote controls can occasionally be mistaken for a phone, so always check the snapshot.';

// Consent (before the attempt).
$string['consentheader'] = 'Webcam monitoring';
$string['consenttext'] = 'Your webcam will be monitored in your browser during this quiz. No video is recorded. A snapshot is saved only if unusual activity is detected, such as looking away from the screen for several seconds, leaving the camera view, another person appearing, or a mobile phone being visible. Snapshots are reviewed by your assessor and deleted automatically after a set period.';
$string['consentcheckbox'] = 'I understand and agree to webcam monitoring for this attempt';
$string['consentrequired'] = 'You must agree to webcam monitoring to start this quiz.';
$string['ruledescription'] = 'This quiz uses webcam monitoring. Snapshots are taken only when unusual activity is detected.';

// Student indicator.
$string['cameraon'] = 'Camera monitoring on';
$string['facenotvisible'] = 'Face not visible';
$string['cameraneeded'] = 'Camera not available – please allow camera access';

// Flags.
$string['flag_lookaway'] = 'Looking away';
$string['flag_noface'] = 'No face';
$string['flag_multiface'] = 'Multiple faces';
$string['flag_camerastopped'] = 'Camera stopped';
$string['flag_phone'] = 'Phone seen';

// Report.
$string['viewreport'] = 'Webcam flag report';
$string['reporttitle'] = 'Webcam integrity report';
$string['reportintro'] = 'Each row is one quiz attempt. The rating is evidence for a human reviewer only; it never changes a grade.';
$string['notenabled'] = 'Webcam flag proctoring is currently switched off for this quiz. Existing evidence is still shown.';
$string['noattempts'] = 'No attempts yet.';
$string['student'] = 'Student';
$string['attempt'] = 'Attempt';
$string['started'] = 'Started';
$string['inprogress'] = 'in progress';
$string['rating'] = 'Integrity rating';
$string['rating_green'] = 'Clear';
$string['rating_amber'] = 'Review';
$string['rating_red'] = 'High concern';
$string['ratinglegend'] = 'Clear: 0–2 flags. Review: 3–9 flags, or a single look-away longer than 15 seconds. High concern: any multiple faces, phone seen or camera stopped, or 10 or more flags.';
$string['reviewed'] = 'Reviewed';
$string['attempttitle'] = '{$a->name} – attempt {$a->attempt}';
$string['backtoreport'] = 'Back to integrity report';
$string['timeline'] = 'Timeline';
$string['snapshots'] = 'Flagged snapshots';
$string['noflags'] = 'No unusual activity was flagged in this attempt.';
$string['allflags'] = 'All flags';
$string['filter'] = 'Show';
$string['lasted'] = 'Lasted {$a} s';
$string['noimage'] = 'No image (camera unavailable)';
$string['summarypage'] = 'Summary page';
$string['questionsx'] = 'Question {$a}';
$string['pagex'] = 'Page {$a}';
$string['review'] = 'Reviewer decision';
$string['note'] = 'Reviewer note';
$string['markreviewed'] = 'Mark as reviewed';
$string['reviewsaved'] = 'Review saved.';
$string['reviewedby'] = 'Reviewed by {$a->name} on {$a->time}.';
$string['humandecision'] = 'Flags can be false alarms (for example looking down at the keyboard). Always check the snapshots before drawing conclusions.';

// Admin settings and task.
$string['retentiondays'] = 'Keep snapshots for (days)';
$string['retentiondays_desc'] = 'Flagged events and snapshots older than this are deleted every night. 0 = keep forever.';
$string['defaultsensitivity'] = 'Default sensitivity';
$string['defaultsensitivity_desc'] = 'Sensitivity pre-selected when a teacher switches this on for a quiz.';
$string['taskcleanup'] = 'Delete old webcam flag snapshots';

// Privacy.
$string['privacy:metadata:ev'] = 'Flagged behaviour detected by the webcam during a quiz attempt.';
$string['privacy:metadata:ev:userid'] = 'The student whose webcam flagged the behaviour.';
$string['privacy:metadata:ev:attemptid'] = 'The quiz attempt.';
$string['privacy:metadata:ev:flagtype'] = 'The type of behaviour flagged.';
$string['privacy:metadata:ev:duration'] = 'How long the behaviour lasted.';
$string['privacy:metadata:ev:timecreated'] = 'When the behaviour was flagged.';
$string['privacy:metadata:rv'] = 'A reviewer\'s decision about an attempt\'s flags.';
$string['privacy:metadata:rv:reviewerid'] = 'The person who reviewed the attempt.';
$string['privacy:metadata:rv:note'] = 'The reviewer\'s note.';
$string['privacy:metadata:rv:timereviewed'] = 'When the review was saved.';
$string['privacy:metadata:files'] = 'Webcam snapshots taken when behaviour was flagged.';

// Live MediaPipe test page.
$string['calibrate'] = 'Webcam flag live test';
$string['cal_intro'] = 'This page runs the same MediaPipe face tracking and the same flag rules as a proctored quiz, so you can see what would be flagged. Everything stays in this browser: nothing is saved or uploaded. Try looking at the side wall, leaving the camera view, having someone lean in, or holding up a mobile phone.';
$string['cal_start'] = 'Start camera';
$string['cal_faces'] = 'Faces seen';
$string['cal_yaw'] = 'Head turn left/right';
$string['cal_pitch'] = 'Head tilt up/down';
$string['cal_fps'] = 'Checks per second';
$string['cal_phone'] = 'Phone confidence';
$string['cal_ok'] = 'OK';
$string['cal_flagged'] = 'Would be flagged';
$string['cal_cooldown'] = 'Waiting (20 s cool-down)';
$string['cal_loading'] = 'Starting camera and loading MediaPipe…';
$string['cal_running'] = 'Running';
$string['cal_error'] = 'Could not start:';
$string['cal_log'] = 'Would-be-flagged snapshots (this browser only)';
$string['cal_clear'] = 'Clear';
$string['cal_lognone'] = 'Nothing flagged yet.';
$string['calibratelink'] = 'Open the live webcam test';
