@echo off
color 0A
echo ================================================
echo   EduVault - Starting Server
echo ================================================
echo.
echo Open browser and go to: http://localhost:8000
echo Login: admin / admin123
echo.
echo Press Ctrl+C to stop the server
echo ================================================
echo.
php artisan serve
pause
