<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * English strings.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Medonex competency report';
$string['medonex_report:viewall'] = 'View all Medonex competency results';
$string['resultsreport'] = 'Medonex results';

// Settings.
$string['bands'] = 'Proficiency bands';
$string['bands_desc'] = 'Minimum percentage for each band. Anything below "Needs review" is "Not competent". Applied to the overall score and to every category, skill and level score. After changing these, press Recalculate on the Medonex results page.';
$string['band_proficient'] = 'Proficient from (%)';
$string['band_competent'] = 'Competent from (%)';
$string['band_needsreview'] = 'Needs review from (%)';

// Bands.
$string['band:proficient'] = 'Proficient';
$string['band:competent'] = 'Competent';
$string['band:needsreview'] = 'Needs review';
$string['band:notcompetent'] = 'Not competent';

// Outcomes and statuses.
$string['outcome:pass'] = 'Pass';
$string['outcome:fail'] = 'Fail';
$string['outcome:nopassmark'] = 'No pass mark';
$string['outcome:pending'] = 'Waiting for grading';
$string['status:correct'] = 'Correct';
$string['status:partial'] = 'Partly correct';
$string['status:wrong'] = 'Incorrect';
$string['status:blank'] = 'Not answered';
$string['status:pending'] = 'Waiting for grading';

// Results list.
$string['allexams'] = 'All exams';
$string['exam'] = 'Exam';
$string['candidate'] = 'Candidate';
$string['agency'] = 'Agency / Company';
$string['finished'] = 'Completed';
$string['score'] = 'Score';
$string['result'] = 'Result';
$string['band'] = 'Proficiency';
$string['certcode'] = 'Certificate code';
$string['validuntil'] = 'Valid until';
$string['neverexpires'] = 'Does not expire';
$string['details'] = 'Details';
$string['noresults'] = 'No results yet. Results appear here when a candidate submits an exam. For attempts made before this plugin was installed, press Recalculate.';
$string['recalculate'] = 'Recalculate all results';
$string['recalculate_help'] = 'Works out the results again for every finished attempt (not previews). Certificate codes already issued are kept.';
$string['recalculated'] = 'Recalculated {$a->done} attempt(s). {$a->failed} could not be calculated.';

// Attempt detail.
$string['attemptresult'] = 'Attempt result';
$string['overall'] = 'Overall';
$string['course'] = 'Course';
$string['discipline'] = 'Discipline';
$string['contacthours'] = 'Contact hours';
$string['assigned'] = 'Assigned';
$string['started'] = 'Started';
$string['timetaken'] = 'Time taken';
$string['passmark'] = 'Pass mark';
$string['questions'] = 'Questions';
$string['correct'] = 'Correct';
$string['incorrect'] = 'Incorrect';
$string['partial'] = 'Partly correct';
$string['notanswered'] = 'Not answered';
$string['bycategory'] = 'Results by category';
$string['byskill'] = 'Results by skill area';
$string['bylevel'] = 'Results by proficiency level';
$string['byquestion'] = 'Question-by-question results';
$string['group'] = 'Group';
$string['marks'] = 'Marks';
$string['percent'] = '%';
$string['code'] = 'Code';
$string['question'] = 'Question';
$string['category'] = 'Category';
$string['skillarea'] = 'Skill area';
$string['level'] = 'Level';
$string['standardref'] = 'Standard';
$string['status'] = 'Status';
$string['response'] = 'Candidate answer';
$string['rightanswer'] = 'Correct answer';
$string['reviewattempt'] = 'Open the Moodle attempt review';
$string['backtolist'] = 'Back to results';
$string['lastcalculated'] = 'Last calculated: {$a}';

// Privacy.
$string['privacy:metadata:local_medonex_result'] = 'The calculated competency result of each finished quiz attempt.';
$string['privacy:metadata:local_medonex_result:userid'] = 'The candidate who made the attempt.';
$string['privacy:metadata:local_medonex_result:scorepct'] = 'The overall score.';
$string['privacy:metadata:local_medonex_result:outcome'] = 'Pass or fail.';
$string['privacy:metadata:local_medonex_result:agency'] = 'The candidate\'s agency at the time of the attempt.';
$string['privacy:metadata:local_medonex_result:certcode'] = 'The certificate code issued for a pass.';
$string['privacy:metadata:local_medonex_result:timefinish'] = 'When the attempt was completed.';
$string['privacy:metadata:local_medonex_result_q'] = 'The candidate\'s answer and result for each question in the attempt.';
$string['privacy:metadata:local_medonex_result_q:response'] = 'The candidate\'s answer.';
$string['privacy:metadata:local_medonex_result_q:status'] = 'Whether the answer was correct.';

// PDF reports (Step 6).
$string['medonex_report:viewown'] = 'Download own Medonex competency report';
$string['pdf:title'] = 'Clinical Competency Report';
$string['pdf:fulltitle'] = 'Clinical Competency Report - full version (with correct answers)';
$string['pdf:certificate'] = 'Certificate';
$string['pdf:confidential'] = 'Confidential - contains correct answers';
$string['pdf:generated'] = 'Generated {$a}';
$string['pdf:outcome:pass'] = 'Passed';
$string['pdf:outcome:fail'] = 'Not passed';
$string['pdf:outcome:nopassmark'] = 'Completed';
$string['pdf:outcome:pending'] = 'Waiting for grading';
$string['pdf:tile:score'] = 'Correct answers';
$string['pdf:tile:incorrect'] = 'Incorrect answers';
$string['pdf:proctoringsummary'] = 'Proctoring summary';
$string['pdf:proctoring'] = 'Proctoring';
$string['pdf:notproctored'] = 'This exam was not proctored';
$string['pdf:contract'] = 'Honesty statement accepted';
$string['pdf:fullscreenexits'] = 'Fullscreen exits';
$string['pdf:focuslosses'] = 'Times the candidate left the exam window (tab / app switches)';
$string['pdf:blocked'] = 'Attempt blocked by proctoring';
$string['pdf:unlocked'] = 'unlocked by an administrator';
$string['pdf:snapshots'] = 'Webcam snapshots taken';
$string['pdf:incorrectresponses'] = 'Incorrect and unanswered questions ({$a})';
$string['pdf:allcorrect'] = 'All questions were answered correctly.';
$string['pdf:youranswer'] = 'Candidate answer';
$string['pdf:notes'] = 'How this result was decided';
$string['pdf:notestext'] = 'Pass or fail is decided by the overall score against the pass mark. Category, skill area and proficiency level scores are shown for information and development planning. Proficiency bands: Proficient {$a->proficient}% and above; Competent {$a->competent}% and above; Needs review {$a->needsreview}% and above; Not competent below {$a->needsreview}%. Correct answers are not shown in the candidate report to protect the question bank.';

// Download pages.
$string['downloadcandidate'] = 'Candidate PDF';
$string['downloadfull'] = 'Full PDF (with answers)';
$string['downloadzip'] = 'Download all as ZIP';
$string['downloadzip_type'] = 'Download all full reports as ZIP';
$string['downloadmine'] = 'Download my report (PDF)';
$string['myresults'] = 'My results';
$string['myresults_none'] = 'You have no exam results yet.';
$string['allmyresults'] = 'All my results';
$string['yourresult'] = 'Your result for this exam';
