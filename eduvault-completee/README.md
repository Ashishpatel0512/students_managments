# EduVault — Student Management System

## FIRST TIME SETUP

### Step 1 — Start XAMPP
Open XAMPP → START Apache → START MySQL

### Step 2 — Create database
Browser → http://localhost/phpmyadmin → New → eduvault → Create

### Step 3 — Open CMD in project folder
cd C:\xampp\htdocs\eduvault

### Step 4 — Run setup (one by one)
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve

### Step 5 — Open browser
http://localhost:8000
Username: admin
Password: admin123

## NEXT TIME
cd C:\xampp\htdocs\eduvault
php artisan serve

## PROBLEMS?
- php not found → Add C:\xampp\php to Windows PATH
- composer not found → Download from getcomposer.org
- Migration error → Start MySQL in XAMPP first
- DB error → Create eduvault database in phpMyAdmin
- DB_PASSWORD error → Open .env and set DB_PASSWORD= (leave blank)
