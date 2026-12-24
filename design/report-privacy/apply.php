<?php
/**
 * Candidates may not open Moodle's attempt review page after a test.
 *
 * Without this, the review page shows a candidate every question, and on some
 * tests the correct answers. After this, a candidate only gets their score and
 * the Medonex candidate report (wrong / unanswered questions, no correct answers).
 * Admins and teachers are not affected: they review through their own permissions.
 *
 * Usage:  php apply.php          apply (saves the old values next to this file)
 *         php apply.php --undo   put the saved values back
 */
define('CLI_SCRIPT', true);
require(__DIR__ . '/../../server/moodle/config.php');

$backup = __DIR__ . '/before.json';
$fields = ['reviewattempt', 'reviewcorrectness', 'reviewrightanswer', 'reviewspecificfeedback', 'reviewgeneralfeedback'];
$undo = in_array('--undo', $argv);

if ($undo) {
    $old = json_decode(file_get_contents($backup), true);
    foreach ($old['quizzes'] as $id => $values) {
        foreach ($values as $f => $v) { $DB->set_field('quiz', $f, $v, ['id' => $id]); }
    }
    foreach ($old['defaults'] as $f => $v) { set_config($f, $v, 'quiz'); }
    echo "Restored " . count($old['quizzes']) . " quizzes and the defaults.\n";
    exit(0);
}

if (!file_exists($backup)) {
    $old = ['quizzes' => [], 'defaults' => []];
    foreach ($DB->get_records('quiz') as $q) {
        foreach ($fields as $f) { $old['quizzes'][$q->id][$f] = (int) $q->$f; }
    }
    foreach ($fields as $f) { $old['defaults'][$f] = (int) get_config('quiz', $f); }
    file_put_contents($backup, json_encode($old, JSON_PRETTY_PRINT));
}

// 0x10000 = "during the attempt" only; nothing after the attempt is finished.
$new = ['reviewattempt' => 0x10000, 'reviewcorrectness' => 0, 'reviewrightanswer' => 0,
    'reviewspecificfeedback' => 0, 'reviewgeneralfeedback' => 0];
foreach ($DB->get_records('quiz', null, 'id', 'id, name') as $q) {
    foreach ($new as $f => $v) { $DB->set_field('quiz', $f, $v, ['id' => $q->id]); }
    echo "Updated quiz {$q->id}: {$q->name}\n";
}
foreach ($new as $f => $v) { set_config($f, $v, 'quiz'); }   // Defaults for tests created later.
echo "Defaults for new tests updated.\n";
