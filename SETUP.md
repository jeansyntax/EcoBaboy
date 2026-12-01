# BWA Farm: Babuyang Walang Amoy manager (Laravel 11 + MySQL)

Needs PHP 8.2 or newer (check with `C:\xampp\php\php.exe -v`), Composer, and XAMPP's MySQL running.

## Run on XAMPP (Windows)
1. Start **MySQL** in the XAMPP control panel.
2. Open phpMyAdmin (http://localhost/phpmyadmin) and create an empty database named `babuyang` (utf8mb4_unicode_ci).
3. Put this folder at `C:\xampp\htdocs\babuyang`, then open a terminal inside it:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   If `php` is not recognized, use `C:\xampp\php\php.exe` instead (also add it to PATH once).
4. Open http://127.0.0.1:8000

If your MySQL root user has a password, set it in `.env` (`DB_PASSWORD`).

## Demo logins (password for both: `password`)
- Farmer: farmer@bwa.test
- Admin (LGU): admin@bwa.test

## What is inside
- Auth with two roles (farmer, admin)
- Pens, pig batches, bedding log, health reports (with simple triage), admin overview and report list
- 3D pen simulator: `/simulator` (any size) and each pen page (uses your real pig count)
- Poppins font is bundled locally in `public/fonts`, three.js in `public/vendor`, so it works offline

## Notes
- Space-per-pig values are starting defaults. Replace them in Admin > Space standards with figures from the BAI or your vet.
- Health severity is a rule-based triage, not a diagnosis.
