@echo off
cd /D %~dp0
echo Stopping MariaDB / MySQL ...
mysql\bin\mysqladmin.exe --host=127.0.0.1 --port=3306 --user=root shutdown >nul 2>&1
ping -n 3 127.0.0.1 >nul
if exist mysql\data\mysql.pid (
    set /p MYSQL_PID=<mysql\data\mysql.pid
    tasklist /FI "PID eq %MYSQL_PID%" 2>nul | find /I "mysqld.exe" >nul
    if errorlevel 1 (
        del mysql\data\mysql.pid >nul 2>&1
    ) else (
        taskkill /PID %MYSQL_PID% /T /F >nul 2>&1
        del mysql\data\mysql.pid >nul 2>&1
    )
)
:exit
