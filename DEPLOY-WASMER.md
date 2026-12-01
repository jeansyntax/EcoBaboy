# Deploying ECO BABOY on Wasmer Edge

Based on Wasmer's Laravel guide (https://docs.wasmer.io/edge/guides/laravel) and Databases page (https://docs.wasmer.io/edge/learn/databases).
Commands are for Windows PowerShell. **Not yet tested end to end on Wasmer**, so the "Check on first deploy" list at the bottom matters.

## 1. One-time setup
1. Create an account at https://wasmer.io and install the Wasmer CLI (https://docs.wasmer.io/install).
2. Log in: `wasmer login`

## 2. Build a clean copy to deploy
Deploy from a fresh clone so your local `.env` (with local passwords) is never uploaded:
```
git clone -b eco-baboy-redesign https://github.com/jeansyntax/EcoBaboy.git ecobaboy-deploy
cd ecobaboy-deploy
composer install --no-dev --optimize-autoloader
php artisan view:cache
```
(`wasmer.toml` in the repo maps the whole folder, including `vendor/`, into the app.)

## 3. First deploy
```
wasmer deploy
```
Follow the prompts (pick an app name). Wasmer creates `app.yaml` and gives you a `*.wasmer.app` URL.

## 4. Create the database
In the Wasmer dashboard, open your app, go to **Databases** and create a **MySQL** database.
- Wasmer injects `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD` automatically. The app already reads `DB_NAME`.
- Managed databases exist only in region `fr-roub1`, and the app must be set to that single region.

## 5. Set the environment
Generate a key once: `php artisan key:generate --show`, then:
```
wasmer app secrets create APP_KEY "base64:...the key you generated..."
wasmer app secrets create APP_ENV production
wasmer app secrets create APP_DEBUG false
wasmer app secrets create APP_URL "https://YOUR-APP.wasmer.app"
wasmer app secrets create APP_TIMEZONE Asia/Manila
wasmer app secrets create DB_CONNECTION mysql
wasmer app secrets create SESSION_DRIVER database
wasmer app secrets create CACHE_STORE database
wasmer app secrets create QUEUE_CONNECTION database
wasmer app secrets create LOG_CHANNEL stderr
```

## 6. Create the tables and your admin (run from your PC)
Get the connection details: `wasmer app database list --with-password`, then in the same PowerShell window:
```
$env:DB_CONNECTION="mysql"; $env:DB_HOST="..."; $env:DB_PORT="..."
$env:DB_DATABASE="..."; $env:DB_USERNAME="..."; $env:DB_PASSWORD="..."
php artisan migrate --force
php artisan db:seed --class=SpaceStandardsSeeder --force
php artisan ecobaboy:make-admin you@example.com "Your Name"
```
**Do not run plain `php artisan db:seed` on the live site.** It creates demo accounts (`admin@bwa.test` / `password`) that anyone could log in with.

## 7. Redeploy and open the site
```
wasmer deploy
```

## Check on first deploy (not confirmed by the docs)
- Laravel writes compiled views and cache under `storage/`. If pages error about an unwritable path, send me the message (a fix is to set `VIEW_COMPILED_PATH`).
- The managed database uses TLS with a private certificate authority. If `migrate` or the site reports an SSL error, send me the message.
- If your PC cannot reach the database host, migrations need another route (for example a protected one-time admin page). Tell me and I will add it.
