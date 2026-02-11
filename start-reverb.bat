@echo off
echo ========================================
echo   Starting Laravel Reverb Server
echo ========================================
echo.
echo Port: 8080
echo Host: localhost
echo.
echo Keep this window open!
echo Press Ctrl+C to stop the server
echo.
echo ========================================
echo.

php artisan reverb:start

pause
