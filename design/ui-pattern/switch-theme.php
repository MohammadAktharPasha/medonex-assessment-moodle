<?php
// Switch the local site theme and purge caches.
// Run: C:\Moodle\server\php\php.exe C:\Moodle\design\ui-pattern\switch-theme.php medonex
//  or: C:\Moodle\server\php\php.exe C:\Moodle\design\ui-pattern\switch-theme.php boost
define('CLI_SCRIPT', true);
require('C:/Moodle/server/moodle/config.php');

$theme = $argv[1] ?? 'medonex';
if (!in_array($theme, ['medonex', 'boost'])) {
    die("Use: medonex or boost\n");
}
set_config('theme', $theme);
theme_reset_all_caches();
purge_all_caches();
echo "Site theme is now: $theme\n";
