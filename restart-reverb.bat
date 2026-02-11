@echo off
echo ========================================
echo   Restarting Laravel Reverb Server
echo ========================================
echo.
echo Clearing cache...
php artisan config:clear
php artisan cache:clear
echo.
echo ========================================
echo   Starting Reverb Server
echo ========================================
echo.
echo Host: 127.0.0.1
echo Port: 8080
echo.
echo Keep this window open!
echo Press Ctrl+C to stop the server
echo.
echo ========================================
echo.

php artisan reverb:start

pause
