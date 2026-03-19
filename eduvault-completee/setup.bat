@echo off
color 0A
echo ================================================
echo   EduVault - Student Management System Setup
echo ================================================
echo.

:: Check PHP
echo [1/7] Checking PHP...
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP not found!
    echo Please make sure XAMPP is installed and add C:\xampp\php to your PATH
    echo.
    echo HOW TO FIX:
    echo 1. Open Windows Search
    echo 2. Type: environment variables
    echo 3. Click: Edit the system environment variables
    echo 4. Click: Environment Variables
    echo 5. Under System Variables, click Path then Edit
    echo 6. Click New and add: C:\xampp\php
    echo 7. Click OK and restart this window
    pause
    exit /b 1
)
echo PHP found!

:: Check Composer
echo.
echo [2/7] Checking Composer...
composer -v >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Composer not found!
    echo Please download from: https://getcomposer.org/Composer-Setup.exe
    echo Install it then run this script again.
    pause
    exit /b 1
)
echo Composer found!

:: Install dependencies
echo.
echo [3/7] Installing Laravel dependencies (this takes 3-5 minutes)...
composer install --no-interaction --prefer-dist
if %errorlevel% neq 0 (
    echo ERROR: composer install failed!
    echo Make sure you have internet connection and try again.
    pause
    exit /b 1
)
echo Dependencies installed!

:: Setup .env
echo.
echo [4/7] Setting up environment file...
if not exist .env (
    copy .env.example .env >nul
    echo .env file created!
) else (
    echo .env already exists, skipping...
)

:: Generate app key
echo.
echo [5/7] Generating application key...
php artisan key:generate
echo Key generated!

:: Ask for DB password
echo.
echo [6/7] Database Setup
echo ================================================
echo Make sure XAMPP MySQL is STARTED before continuing!
echo Also create a database named "eduvault" in phpMyAdmin:
echo   http://localhost/phpmyadmin
echo   Click New - type eduvault - click Create
echo ================================================
echo.
set /p dbpass="Enter your MySQL password (press ENTER if no password): "

:: Update .env with password
powershell -Command "(gc .env) -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=%dbpass%' | Out-File -encoding ASCII .env"
powershell -Command "(gc .env) -replace 'DB_DATABASE=.*', 'DB_DATABASE=eduvault' | Out-File -encoding ASCII .env"
powershell -Command "(gc .env) -replace 'DB_USERNAME=.*', 'DB_USERNAME=root' | Out-File -encoding ASCII .env"
echo Database configured!

:: Run migrations
echo.
echo [7/7] Running database migrations and seeding demo data...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo ERROR: Migration failed!
    echo Make sure MySQL is running in XAMPP and the "eduvault" database exists.
    pause
    exit /b 1
)
php artisan db:seed --force
echo Database ready with demo data!

:: Clear caches
echo.
echo Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

:: Done
echo.
echo ================================================
echo   SETUP COMPLETE! 
echo ================================================
echo.
echo Starting server...
echo Open your browser and go to: http://localhost:8000
echo.
echo Login with:
echo   Username: admin
echo   Password: admin123
echo.
echo ================================================
php artisan serve
pause
