@echo off
setlocal EnableExtensions EnableDelayedExpansion
title Starting Medonex Moodle...
cd /D "%~dp0server"

set "NO_PAUSE=0"
if /I "%~1"=="--no-pause" set "NO_PAUSE=1"
if /I "%~1"=="/nopause" set "NO_PAUSE=1"

echo ========================================================
echo   Medonex Moodle Launcher
echo ========================================================
echo.

if not exist "php\php.exe" (
    echo [ERROR] Could not find server\php\php.exe
    if "%NO_PAUSE%"=="0" pause
    exit /b 1
)

:: 1. Clean up stale PID files if the recorded process is no longer running
if exist "apache\logs\httpd.pid" (
    set /p APACHE_PID=<"apache\logs\httpd.pid"
    tasklist /FI "PID eq !APACHE_PID!" 2>nul | find /I "httpd.exe" >nul
    if errorlevel 1 (
        echo [INFO] Removing stale Apache PID file ^(PID !APACHE_PID!^)...
        del /f /q "apache\logs\httpd.pid" >nul 2>&1
    ) else (
        echo [INFO] Moodle Apache is already running ^(PID !APACHE_PID!^).
        set "MOODLE_APACHE_RUNNING=1"
    )
)

if exist "mysql\data\mysql.pid" (
    set /p MYSQL_PID=<"mysql\data\mysql.pid"
    tasklist /FI "PID eq !MYSQL_PID!" 2>nul | find /I "mysqld.exe" >nul
    if errorlevel 1 (
        echo [INFO] Removing stale MariaDB PID file ^(PID !MYSQL_PID!^)...
        del /f /q "mysql\data\mysql.pid" >nul 2>&1
    ) else (
        echo [INFO] Moodle MariaDB is already running ^(PID !MYSQL_PID!^).
        set "MOODLE_MYSQL_RUNNING=1"
    )
)

if defined MOODLE_APACHE_RUNNING if defined MOODLE_MYSQL_RUNNING (
    echo.
    echo [OK] Moodle is already running at http://localhost/
    exit /b 0
)

if defined MOODLE_APACHE_RUNNING if not defined MOODLE_MYSQL_RUNNING (
    echo [WARN] Apache is running without MariaDB. Stopping partial instance...
    call "apache_stop.bat"
)
if defined MOODLE_MYSQL_RUNNING if not defined MOODLE_APACHE_RUNNING (
    echo [WARN] MariaDB is running without Apache. Stopping partial instance...
    call "mysql_stop.bat"
)

:: 2. Verify required ports (80, 443, 3306) are free before starting
php\php.exe -n -f "install\moodle_ctl.php" check-ports
if errorlevel 1 (
    echo.
    echo Processes currently listening on ports 80, 443, or 3306:
    netstat -ano | findstr /R ":80 .*LISTENING :443 .*LISTENING :3306 .*LISTENING"
    echo.
    echo [HINT] Stop any conflicting XAMPP/IIS/MySQL instance ^(e.g. C:\xampp^) and retry.
    if "%NO_PAUSE%"=="0" pause
    exit /b 1
)

:: 3. Refresh XAMPP paths only if install.sys is missing or folder moved
php\php.exe -n -f "install\moodle_ctl.php" check-install
if errorlevel 10 (
    echo [INFO] Updating XAMPP configuration paths for %CD%...
    php\php.exe -n -d output_buffering=0 -q "install\install.php"
)

:: 4. Start Apache and MariaDB via xampp_start.exe in a dedicated console window
echo [INFO] Starting Apache and MariaDB...
start "Medonex Moodle Server (Use Stop Moodle.bat to shut down)" /D "%CD%" cmd /c "xampp_start.exe"

:: 5. Wait for Apache (port 80 HTTP) and MariaDB (mysqli / mysqladmin ping)
php\php.exe -n -d extension_dir=php\ext -d extension=mysqli -f "install\moodle_ctl.php" wait-ready
if errorlevel 1 (
    if "%NO_PAUSE%"=="0" pause
    exit /b 1
)

echo.
echo [OK] Moodle started successfully!
echo      Local URL: http://localhost/
echo      To shut down safely, run: Stop Moodle.bat
echo.
exit /b 0
