<?php
// Apply Medonex competency labels (skillarea / proficiencylevel / standardref)
// to the 110 clinical questions in the MEDONEX-MASTER question bank on the
// Moodle 5.3 server.
//
// Questions are matched by their code (e.g. CARD-01), never by database id,
// because ids differ between the local site and the server.
//   - 96 imported from clinical_questions_v1.xml: matched by idnumber.
//   - 14 imported from the GIFT file: matched by question name ("CARD-01 ...").
//
// Usage (on the server, from the folder holding this script, the PHP data
// file and the CSV):
//   sudo -u www-data php apply_labels_server.php            -> dry run: shows what it WOULD do, changes nothing
//   sudo -u www-data php apply_labels_server.php --apply    -> saves the labels
//
// Optional: --moodle=/path/to/moodle  (default /var/www/moodle)

define('CLI_SCRIPT', true);

$moodle = '/var/www/moodle';
foreach ($argv as $a) {
    if (strpos($a, '--moodle=') === 0) {
        $moodle = substr($a, 9);
    }
}
$apply = in_array('--apply', $argv);

require($moodle . '/config.php');
require_once($CFG->libdir . '/questionlib.php');

\core\session\manager::set_user(get_admin());

$dir = __DIR__;
$skills = ['M' => 'Medication', 'G' => 'General Knowledge', 'S' => 'Specialty Skill Assessment',
           'T' => 'Technical Knowledge', 'A' => 'Anatomy Recognition', 'C' => 'Compliance and Safety'];
$levels = ['B' => 'Basic', 'I' => 'Intermediate', 'A' => 'Advanced'];

// ---------- 1. Wanted labels, keyed by question code ----------
$wanted = []; // code => [skill, level, ref]
$rows = require($dir . '/clinical_questions_v1.php');
foreach ($rows as [$cat, $code, $title, $q, $c, $w1, $w2, $w3, $s, $l, $ref]) {
    $wanted[$code] = [$skills[$s], $levels[$l], $ref];
}
$fh = fopen($dir . '/question_labels_review.csv', 'r');
$header = fgetcsv($fh);
$header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
while (($r = fgetcsv($fh)) !== false) {
    $r = array_combine($header, $r);
    if ($r['course'] !== 'MEDONEX-MASTER') {
        continue;
    }
    $code = strtok($r['question_name'], ' ');
    $wanted[$code] = [trim($r['skill_area']), trim($r['proficiency_level']), trim($r['standard_reference'])];
}
fclose($fh);
echo "Labels to apply: " . count($wanted) . " question codes\n";

// ---------- 2. Find the Master Question Bank inside course MEDONEX-MASTER ----------
$course = $DB->get_record('course', ['shortname' => 'MEDONEX-MASTER'], '*', MUST_EXIST);
$coursectx = context_course::instance($course->id);
$master = null;
foreach ($DB->get_records('question_categories', ['name' => 'Master Question Bank']) as $cat) {
    $ctx = context::instance_by_id($cat->contextid);
    if (strpos($ctx->path . '/', $coursectx->path . '/') === 0) {
        if ($master) {
            throw new moodle_exception('More than one "Master Question Bank" in MEDONEX-MASTER - stop and check.');
        }
        $master = $cat;
    }
}
if (!$master) {
    throw new moodle_exception('No "Master Question Bank" category found in MEDONEX-MASTER.');
}
$catids = array_keys($DB->get_records('question_categories', ['parent' => $master->id], '', 'id'));
echo "Master Question Bank id {$master->id}, " . count($catids) . " sub-categories\n";

// ---------- 3. Latest version of every question in those categories ----------
[$insql, $params] = $DB->get_in_or_equal($catids);
$questions = $DB->get_records_sql("
    SELECT q.id, q.name, qbe.idnumber
      FROM {question} q
      JOIN {question_versions} qv ON qv.questionid = q.id
      JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
     WHERE qbe.questioncategoryid $insql
       AND qv.version = (SELECT MAX(v.version) FROM {question_versions} v
                          WHERE v.questionbankentryid = qbe.id)", $params);
echo "Questions found in bank: " . count($questions) . "\n\n";

// ---------- 4. Match and apply ----------
$handler = \qbank_customfields\customfield\question_handler::create();
$fields = [];
foreach ($handler->get_fields() as $f) {
    $fields[$f->get('shortname')] = $f;
}
foreach (['skillarea', 'proficiencylevel', 'standardref'] as $need) {
    if (empty($fields[$need])) {
        throw new moodle_exception("Question custom field '$need' is missing - create it first (step 8a).");
    }
}
$optionindex = function (string $field, string $value) use ($fields): int {
    $idx = array_search($value, $fields[$field]->get_options());
    if (!$idx) {
        throw new moodle_exception("'$value' is not an option of $field - check the dropdown options.");
    }
    return (int)$idx;
};

$done = 0;
$seen = [];
$unmatched = [];
foreach ($questions as $q) {
    $code = ($q->idnumber !== null && $q->idnumber !== '') ? $q->idnumber : strtok($q->name, ' ');
    if (!isset($wanted[$code])) {
        $unmatched[] = "q{$q->id} '{$q->name}'";
        continue;
    }
    if (isset($seen[$code])) {
        throw new moodle_exception("Code $code appears twice in the bank (duplicate import?) - stop and check.");
    }
    $seen[$code] = true;
    [$skill, $level, $ref] = $wanted[$code];
    $data = (object)[
        'id' => $q->id,
        'customfield_skillarea' => $optionindex('skillarea', $skill),
        'customfield_proficiencylevel' => $optionindex('proficiencylevel', $level),
        'customfield_standardref' => $ref,
    ];
    printf("%-11s %-28s %-13s %s\n", $code, $skill, $level, $ref);
    if ($apply) {
        $handler->instance_form_save($data);
    }
    $done++;
}

$missing = array_diff(array_keys($wanted), array_keys($seen));
echo "\nMatched: $done of " . count($questions) . " questions\n";
if ($unmatched) {
    echo "Questions with no label data (" . count($unmatched) . "):\n  " . implode("\n  ", $unmatched) . "\n";
}
if ($missing) {
    echo "Label codes with no matching question (" . count($missing) . "): " . implode(', ', $missing) . "\n";
}
echo $apply ? "\nAPPLIED: labels saved.\n" : "\nDRY RUN: nothing was changed. Run again with --apply to save.\n";
