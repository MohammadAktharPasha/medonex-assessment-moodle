<?php
define('CLI_SCRIPT', true);
require_once('C:/Moodle/server/moodle/config.php');
global $DB;

$settings = $DB->get_records('quizaccess_seb_quizsettings');
foreach ($settings as $s) {
    echo "Quiz ID: " . $s->quizid . "\n";
    foreach ((array)$s as $k => $v) {
        if (!empty($v) && strlen($v) < 100) {
            echo "  $k: $v\n";
        }
    }
    echo "--------------------------\n";
}
