<?php
// CLI: 1) import clinical_questions_v1.php into MEDONEX-MASTER question bank (Moodle XML importer)
//      2) apply Medonex competency labels (skillarea / proficiencylevel / standardref)
//         - new clinical questions: from clinical_questions_v1.php
//         - existing questions: from question_labels_review.csv
// Usage: php import_clinical_and_labels.php [--labels-only]
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/format.php');
require_once($CFG->dirroot . '/question/format/xml/format.php');

\core\session\manager::set_user(get_admin());
$labelsonly = in_array('--labels-only', $argv);
$dir = __DIR__;
$rows = require($dir . '/clinical_questions_v1.php');
$skills = ['M' => 'Medication', 'G' => 'General Knowledge', 'S' => 'Specialty Skill Assessment',
           'T' => 'Technical Knowledge', 'A' => 'Anatomy Recognition', 'C' => 'Compliance and Safety'];
$levels = ['B' => 'Basic', 'I' => 'Intermediate', 'A' => 'Advanced'];

$course = $DB->get_record('course', ['shortname' => 'MEDONEX-MASTER'], '*', MUST_EXIST);
$coursecontext = context_course::instance($course->id);
$master = $DB->get_record('question_categories', ['name' => 'Master Question Bank', 'contextid' => $coursecontext->id], '*', MUST_EXIST);

// ---------- 1. Build Moodle XML and import ----------
if (!$labelsonly) {
    $x = fn($s) => htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<quiz>\n";
    $lastcat = null;
    foreach ($rows as [$cat, $code, $title, $q, $correct, $w1, $w2, $w3]) {
        if ($cat !== $lastcat) {
            $xml .= "<question type=\"category\"><category><text>\$course\$/top/Master Question Bank/" . $x($cat) . "</text></category></question>\n";
            $lastcat = $cat;
        }
        $xml .= "<question type=\"multichoice\">\n<name><text>" . $x("$code $title") . "</text></name>\n"
              . "<questiontext format=\"html\"><text>" . $x('<p>' . $x($q) . '</p>') . "</text></questiontext>\n"
              . "<generalfeedback format=\"html\"><text></text></generalfeedback>\n"
              . "<defaultgrade>1</defaultgrade><penalty>0</penalty><hidden>0</hidden><idnumber>" . $x($code) . "</idnumber>\n"
              . "<single>true</single><shuffleanswers>true</shuffleanswers><answernumbering>abc</answernumbering><showstandardinstruction>0</showstandardinstruction>\n"
              . "<answer fraction=\"100\" format=\"html\"><text>" . $x($x($correct)) . "</text></answer>\n";
        foreach ([$w1, $w2, $w3] as $w) {
            $xml .= "<answer fraction=\"0\" format=\"html\"><text>" . $x($x($w)) . "</text></answer>\n";
        }
        $xml .= "</question>\n";
    }
    $xml .= "</quiz>\n";
    $xmlfile = $dir . '/clinical_questions_v1.xml';
    file_put_contents($xmlfile, $xml);

    // Skip if already imported (idempotent).
    $existing = $DB->count_records_sql("SELECT COUNT(1) FROM {question_bank_entries} qbe
        JOIN {question_categories} qc ON qc.id = qbe.questioncategoryid
        WHERE qc.contextid = ? AND qbe.idnumber = 'CARD-05'", [$coursecontext->id]);
    if ($existing) {
        echo "Already imported - skipping import.\n";
    } else {
        $qformat = new qformat_xml();
        $qformat->setCategory($master);
        $qformat->setContexts([$coursecontext]);
        $qformat->setCourse($course);
        $qformat->setFilename($xmlfile);
        $qformat->setRealfilename('clinical_questions_v1.xml');
        $qformat->setMatchgrades('error');
        $qformat->setCatfromfile(true);
        $qformat->setContextfromfile(true);
        $qformat->setStoponerror(true);
        $qformat->set_display_progress(false);
        ob_start();
        $ok = $qformat->importpreprocess() && $qformat->importprocess() && $qformat->importpostprocess();
        $log = ob_get_clean();
        if (!$ok) { echo strip_tags($log); throw new moodle_exception('Import failed'); }
        echo "Imported " . count($rows) . " questions.\n";
    }
}

// ---------- 2. Apply labels ----------
$handler = \qbank_customfields\customfield\question_handler::create();
$apply = function (int $qid, string $skill, string $level, string $ref) use ($handler) {
    $fields = [];
    foreach ($handler->get_fields() as $f) { $fields[$f->get('shortname')] = $f; }
    $data = (object)['id' => $qid];
    if ($skill !== '') {
        $idx = array_search($skill, $fields['skillarea']->get_options());
        if (!$idx) { throw new coding_exception("Unknown skill '$skill' for q$qid"); }
        $data->customfield_skillarea = $idx;
    }
    if ($level !== '') {
        $idx = array_search($level, $fields['proficiencylevel']->get_options());
        if (!$idx) { throw new coding_exception("Unknown level '$level' for q$qid"); }
        $data->customfield_proficiencylevel = $idx;
    }
    if ($ref !== '') { $data->customfield_standardref = $ref; }
    if (count((array)$data) > 1) { $handler->instance_form_save($data); return 1; }
    return 0;
};

$done = 0;
// 2a. New clinical questions (find by idnumber within the course bank).
foreach ($rows as [$cat, $code, $title, $q, $c, $w1, $w2, $w3, $s, $l, $ref]) {
    $qid = $DB->get_field_sql("SELECT q.id FROM {question} q
        JOIN {question_versions} qv ON qv.questionid = q.id
        JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
        JOIN {question_categories} qc ON qc.id = qbe.questioncategoryid
        WHERE qc.contextid = ? AND qbe.idnumber = ?", [$coursecontext->id, $code], MUST_EXIST);
    $done += $apply((int)$qid, $skills[$s], $levels[$l], $ref);
}
echo "Labelled new clinical questions: $done\n";

// 2b. Existing questions from the reviewed CSV.
$done = 0;
$fh = fopen($dir . '/question_labels_review.csv', 'r');
$header = fgetcsv($fh);
$header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
while (($r = fgetcsv($fh)) !== false) {
    $r = array_combine($header, $r);
    if (!$DB->record_exists('question', ['id' => $r['question_id']])) { continue; }
    $done += $apply((int)$r['question_id'], trim($r['skill_area']), trim($r['proficiency_level']), trim($r['standard_reference']));
}
fclose($fh);
echo "Labelled existing questions from CSV: $done\n";
