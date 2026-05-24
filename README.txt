Yummy Laravel Project (scaffold)
===============================

This is a lightweight scaffold created from your uploaded template.
It contains:
 - public/ (frontend assets copied from template)
 - routes/web.php
 - app/Http/Controllers/PageController.php
 - app/Http/Controllers/AuthController.php
 - app/Models/User.php
 - resources/views/layouts/app.blade.php
 - resources/views/pages/*.blade.php
 - database/migrations/2025_11_10_000000_create_users_table.php

How to install and run locally
------------------------------
1. Make sure you have PHP (>=8.0), Composer, and MySQL/SQLite installed.
2. Copy this project into your working folder.
3. In project folder run:
   composer install
   cp .env.example .env
   php artisan key:generate
   # configure DB in .env (DB_CONNECTION, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
   php artisan migrate
   php artisan serve

Notes
-----
- This scaffold does NOT include vendor/ (run composer install).
- It uses manual auth controllers. For production, improve validation, add email verification and password reset.
- Replace the placeholder Blade content with the original template HTML fragments (the public/ folder contains the assets).
