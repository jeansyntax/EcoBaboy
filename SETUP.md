# ECO BABOY: eco-friendly hog farm manager (Laravel 12 + MySQL)

Needs PHP 8.2 or newer (check with `C:\xampp\php\php.exe -v`), Composer, and XAMPP's MySQL running.

## Run on XAMPP (Windows)
1. Start **MySQL** in the XAMPP control panel.
2. Open phpMyAdmin (http://localhost/phpmyadmin) and create an empty database named `babuyang` (utf8mb4_unicode_ci).
3. Put this folder at `C:\xampp\htdocs\ecobaboy`, then open a terminal inside it:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   If `php` is not recognized, use `C:\xampp\php\php.exe` instead (also add it to PATH once).
4. Open http://127.0.0.1:8000 to see the welcome page.

If your MySQL root user has a password, set it in `.env` (`DB_PASSWORD`).
`vendor/` and `.env` are not stored in Git: `composer install` and the steps above recreate them.

## Demo logins (password for both: `password`)
- Farmer: farmer@bwa.test
- Admin (LGU): admin@bwa.test

## What is inside
- Welcome page, login and registration
- Auth with two roles (farmer, admin)
- Dashboard with KPIs, pen occupancy, pigs by stage, alerts and recent health reports
- Pens, pig batches, bedding log, health reports (with simple triage), admin overview and report list
- 3D pen simulator: `/simulator` (any size) and each pen page (uses your real pig count)
- Poppins font is bundled locally in `public/fonts`, three.js in `public/vendor`, so it works offline

## Design
- Font: Poppins. Colors: white with moose green (`--moose-*` variables at the top of `public/css/app.css`).
- Logo: `public/images/ecobaboy-logo.png` (transparent PNG), plus `favicon.png` and `apple-touch-icon.png`.
- Layouts: `resources/views/layouts/app.blade.php` (signed-in app) and `layouts/public.blade.php` (welcome, login, register).

## Hosting
See `DEPLOY-WASMER.md` for deploying on Wasmer Edge.

## Notes
- Space-per-pig values are starting defaults. Replace them in Admin > Space standards with figures from the BAI or your vet.
- Health severity is a rule-based triage, not a diagnosis.
