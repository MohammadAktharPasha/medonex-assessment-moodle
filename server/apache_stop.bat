@echo off
cd /D %~dp0
echo Stopping Apache ...
if exist apache\logs\httpd.pid (
    set /p HTTPD_PID=<apache\logs\httpd.pid
)
if defined HTTPD_PID (
    taskkill /PID %HTTPD_PID% /T /F >nul 2>&1
) else (
    for /f %%P in ('powershell -NoProfile -Command "Get-CimInstance Win32_Process -Filter \"Name='httpd.exe'\" | Where-Object { $_.ExecutablePath -like '*\Moodle\server\*' } | Select-Object -ExpandProperty ProcessId"') do (
        taskkill /PID %%P /T /F >nul 2>&1
    )
)
if exist apache\logs\httpd.pid del apache\logs\httpd.pid
:exit
