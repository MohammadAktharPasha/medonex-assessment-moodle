<?php
// Helper CLI for Start Moodle.bat (avoids cmd.exe quoting/escaping issues).
$action = $argv[1] ?? '';

switch ($action) {
    case 'check-ports':
        $ports = [80 => 'Apache HTTP', 443 => 'Apache HTTPS', 3306 => 'MariaDB'];
        $busy = false;
        foreach ($ports as $port => $label) {
            $sock = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.4);
            if ($sock) {
                fclose($sock);
                echo "[ERROR] Port $port ($label) is already in use by another process.\n";
                $busy = true;
            }
        }
        exit($busy ? 1 : 0);

    case 'check-install':
        $cwd = strtolower(getcwd());
        $sys = __DIR__ . DIRECTORY_SEPARATOR . 'install.sys';
        if (file_exists($sys)) {
            $lines = file($sys);
            if (isset($lines[0]) && preg_match('/^DIR\s*=\s*(.+)$/i', trim($lines[0]), $m)) {
                if (strtolower(trim($m[1])) === $cwd) {
                    exit(0);
                }
            }
        }
        exit(10);

    case 'wait-ready':
        $maxSeconds = 240;
        $step = 2;
        $iterations = intdiv($maxSeconds, $step);
        for ($i = 1; $i <= $iterations; $i++) {
            sleep($step);
            $elapsed = $i * $step;

            $mysqlOk = false;
            if (function_exists('mysqli_connect')) {
                mysqli_report(MYSQLI_REPORT_OFF);
                try {
                    $db = @mysqli_connect('127.0.0.1', 'root', '', 'moodle', 3306);
                    if ($db) {
                        mysqli_close($db);
                        $mysqlOk = true;
                    }
                } catch (\Throwable $e) {
                    $mysqlOk = false;
                }
            } else {
                $out = [];
                $rc = 1;
                @exec('mysql\\bin\\mysqladmin.exe --host=127.0.0.1 --port=3306 --user=root ping 2>&1', $out, $rc);
                if ($rc === 0) {
                    $mysqlOk = true;
                }
            }

            $httpOk = false;
            if ($mysqlOk) {
                $sock = @fsockopen('127.0.0.1', 80, $errno, $errstr, 2.0);
                if ($sock) {
                    stream_set_timeout($sock, 10);
                    fwrite($sock, "HEAD /pix/favicon.ico HTTP/1.0\r\nHost: localhost\r\nConnection: close\r\n\r\n");
                    $resp = fgets($sock, 128);
                    fclose($sock);
                    if ($resp !== false && stripos($resp, 'HTTP/') === 0) {
                        $httpOk = true;
                    }
                }
            }

            if ($mysqlOk && $httpOk) {
                exit(0);
            }

            if ($elapsed % 10 === 0) {
                echo "  Waiting for Apache & MariaDB... ({$elapsed}s)\n";
                flush();
            }
        }
        echo "[ERROR] Timed out after {$maxSeconds}s waiting for Apache/MariaDB.\n";
        echo "        Check server\\apache\\logs\\error.log and server\\mysql\\data\\mysql_error.log.\n";
        exit(1);

    default:
        fwrite(STDERR, "Usage: moodle_ctl.php <check-ports|check-install|wait-ready>\n");
        exit(2);
}
