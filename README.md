The Uhillian Archive (2022) — Project Documentation

Overview
- This repository is a preserved snapshot of my Laravel-based web application originally built in 2022. It powers features around courses, teachers, clubs, a student magazine, and user accounts (with verification, likes, comments, notifications).
- The goal of this archive is to keep the code accessible and understandable. We added lightweight documentation without changing behavior.
- you can find the original project here: https://github.com/felixwugithub/theuhillian-
  Tech stack
- PHP 8.x, Laravel (8/9 era)
- Blade views, Laravel Mix/Vite-era assets in resources/
- MySQL/MariaDB (typical for Laravel), queues/notifications, email verification, user auth

Getting started
1) Requirements
    - PHP 8.0+
    - Composer
    - Node.js (for building frontend assets if needed)
    - A MySQL/MariaDB database

2) Install
    - cp theuhillian-/.env.example theuhillian-/.env
    - Update DB_*, MAIL_*, and APP_URL in theuhillian-/.env
    - cd theuhillian-
    - composer install
    - php artisan key:generate
    - php artisan migrate --seed (optional, if seeders exist and you want sample data)
    - npm install && npm run dev or npm run prod (optional if you need to rebuild assets)

3) Serve
    - php artisan serve
    - Visit http://localhost:8000 (routes redirect to /courses)

Repository layout (top-level)
- index.js — placeholder scaffold for this archive workspace.
- theuhillian-/ — the Laravel application root.
    - app/ — application code (Controllers, Models, Providers)
    - routes/ — route definitions (web.php, api.php)
    - resources/ — Blade views, JS, CSS/Sass
    - public/ — publicly served assets
    - database/ — migrations, factories, seeders
    - tests/ — PHPUnit tests
    - vendor/ — Composer dependencies (committed here for archival completeness)

Key domains (high level)
- Courses & Teachers: view, search, and manage course-teacher associations; reviews on courses.
- Clubs: join/quit clubs, posts, cover images, and related membership.
- Magazine (Articles): list, display, like, comment, and upload articles (admins only).
- Users & Auth: registration/login, email verification, notifications, dashboard.

Notable routes
- Defined in theuhillian-/routes/web.php
- Home redirects to /courses
- Magazine: /magazine, /magazine/article/{title}
- Clubs: /clubs, /club/{club_name}
- Courses: /courses, /filter, /teachers

Maintenance and archival notes
- This codebase reflects the 2022 implementation with minimal adjustments. We only added comments/docblocks and documentation files in May 2026.
- No functional changes were made. If you plan to run it in production, review dependencies and upgrade Laravel and PHP accordingly.
- Email verification and certain actions require a configured mailer.
- Uploaded files (PDFs, images) use storage/app/public; run php artisan storage:link to expose them at public/storage.

Testing
- From theuhillian-/: php artisan test
- If tests rely on database, configure testing DB in phpunit.xml or .env.testing.

# The-Uhillian-PHP-Archive
