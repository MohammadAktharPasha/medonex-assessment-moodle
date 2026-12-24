<?php
// Applies (or with --undo, removes) the Medonex UI pattern on the local Moodle.
// Run: C:\Moodle\server\php\php.exe C:\Moodle\design\ui-pattern\apply.php [--undo]
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$dir  = __DIR__;
$undo = in_array('--undo', $argv ?? []);

if ($undo) {
    set_config('scsspre', '', 'theme_boost');
    set_config('scss', '', 'theme_boost');
    set_config('additionalhtmlhead', '');
    echo "Removed UI pattern.\n";
} else {
    set_config('scsspre', file_get_contents("$dir/01-raw-initial-scss.scss"), 'theme_boost');
    set_config('scss', file_get_contents("$dir/02-raw-scss.scss"), 'theme_boost');
    set_config('additionalhtmlhead', file_get_contents("$dir/03-additional-html-head.html"));
    echo "Applied UI pattern.\n";
}

theme_reset_all_caches();
purge_all_caches();
echo "Caches purged.\n";
