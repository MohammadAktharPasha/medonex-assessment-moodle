<?php
define('CLI_SCRIPT', true);
require_once('C:/Moodle/server/moodle/config.php');

$settings = \quizaccess_seb\seb_quiz_settings::get_record(['quizid' => 2]);
$xml = $settings->get_config();
echo "Config length: " . strlen($xml) . "\n";
file_put_contents('C:\Moodle\generated_quiz.seb', $xml);
echo "Saved to C:\\Moodle\\generated_quiz.seb\n";
