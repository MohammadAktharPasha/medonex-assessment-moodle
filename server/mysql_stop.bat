@echo off
setlocal EnableExtensions EnableDelayedExpansion
cd /D %~dp0
echo Stopping MariaDB / MySQL ...
mysql\bin\mysqladmin.exe --host=127.0.0.1 --port=3306 --user=root shutdown >nul 2>&1
if not exist mysql\data\mysql.pid goto exit
set /p MYSQL_PID=<mysql\data\mysql.pid
rem Wait up to 30 seconds for a clean shutdown before forcing it.
for /L %%i in (1,1,15) do (
    tasklist /FI "PID eq !MYSQL_PID!" 2>nul | "%SystemRoot%\System32\find.exe" /I "mysqld.exe" >nul
    if errorlevel 1 goto removepid
    ping -n 3 127.0.0.1 >nul
)
echo MariaDB did not stop within 30 seconds - forcing it to close.
taskkill /PID !MYSQL_PID! /T /F >nul 2>&1
:removepid
del mysql\data\mysql.pid >nul 2>&1
:exit
