@echo off
title Medonex Public Assessment Tunnel
echo ========================================================
echo Starting Medonex Cloudflare Public Tunnel for Moodle...
echo ========================================================
echo.
"C:\Program Files (x86)\cloudflared\cloudflared.exe" tunnel --url http://localhost:80
pause
