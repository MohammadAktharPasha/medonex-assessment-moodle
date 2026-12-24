@echo off
setlocal EnableExtensions EnableDelayedExpansion
title Stopping Medonex Moodle...
cd /D "%~dp0server"

echo ========================================================
echo   Stopping Medonex Moodle Server
echo ========================================================
echo.

if exist "xampp_stop.exe" (
    "xampp_stop.exe"
)

ping -n 3 127.0.0.1 >nul

:: Fallback if Apache or MariaDB from this folder is still running
if exist "apache\logs\httpd.pid" (
    set /p APACHE_PID=<"apache\logs\httpd.pid"
    tasklist /FI "PID eq !APACHE_PID!" 2>nul | find /I "httpd.exe" >nul
    if not errorlevel 1 (
        echo [INFO] Running fallback Apache shutdown...
        call "apache_stop.bat"
    ) else (
        del /f /q "apache\logs\httpd.pid" >nul 2>&1
    )
)

if exist "mysql\data\mysql.pid" (
    set /p MYSQL_PID=<"mysql\data\mysql.pid"
    tasklist /FI "PID eq !MYSQL_PID!" 2>nul | find /I "mysqld.exe" >nul
    if not errorlevel 1 (
        echo [INFO] Running fallback MariaDB shutdown...
        call "mysql_stop.bat"
    ) else (
        del /f /q "mysql\data\mysql.pid" >nul 2>&1
    )
)

echo.
echo [OK] Moodle server stopped.
exit /b 0
