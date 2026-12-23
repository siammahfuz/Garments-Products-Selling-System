# Installation Guide — Aurelia Atelier

This guide walks through installing the store on **Windows WAMP** step by step. You do not need to write any code — just run the listed commands in order.

---

## 1. Requirements

| Software | Version / Notes |
|---|---|
| Windows + WAMP | Apache with `mod_rewrite` enabled, PHP 8.2 or newer |
| PHP extensions | `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`, `zip`, `gd` (recommended) |
| Composer | 2.x (`https://getcomposer.org`) |
| Node.js + npm | Node 20+ (`https://nodejs.org`) |
| MySQL / MariaDB | MySQL 8.0+ or 9.x |

**Enable in WAMP:** click the WAMP tray icon → `Apache` → `Apache modules` → make sure `rewrite_module` is checked. Also enable `php_mbstring` and `php_openssl` under `PHP` → `PHP extensions`. Restart all services.

---

## 2. Place the Project

The project folder is:

```
C:\wamp64\www\garments-store
```

Do **not** put it inside another folder with spaces. The final storefront URL will be:

```
http://localhost/garments-store/public
```

Admin login URL:

```
http://localhost/garments-store/public/admin/login
```

---

## 3. Install PHP & Frontend Dependencies

Open **PowerShell** or **Command Prompt** and run:

```powershell
cd C:\wamp64\www\garments-store
composer install
npm install
npm run build
```

`npm run build` creates `public/build/manifest.json` and the compiled CSS/JS. **This step is required** — without it the pages will load unstyled.

---

## 4. Configure `.env`

```powershell
copy .env.example .env
php artisan key:generate
```

Open `.env` in Notepad and set these values for WAMP:

```dotenv
APP_NAME="Aurelia Atelier"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/garments-store/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=garments_store
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
```

> On WAMP, the default MySQL user is `root` with an **empty** password. If you set a password, enter it in `DB_PASSWORD`.

---

## 5. Create the Database

Open **phpMyAdmin** (`http://localhost/phpmyadmin`) → click **Databases** → create a database named:

```
garments_store
```

Choose collation `utf8mb4_unicode_ci` (or leave the default). Then run:

```powershell
cd C:\wamp64\www\garments-store
php artisan migrate:fresh --seed --force
```

This creates all tables and inserts the demo catalog (20 products, 257 size/color variants, 22 categories, 49 local SVG images, banners, coupons, pages, blog posts, sample orders, and user accounts).

> `migrate:fresh` **deletes existing tables** before recreating them. Use `php artisan migrate --seed --force` instead if you already have real orders you want to keep.

---

## 6. Verify the Installation

1. Visit **http://localhost/garments-store/public** — you should see the Aurelia Atelier home page with styled images.
2. Visit **http://localhost/garments-store/public/shop** — 20 products should appear; filters and sorting should work.
3. Add a product to the cart, apply coupon `WELCOME10` (needs ৳1,500+ subtotal), and place a Cash on Delivery order.
4. Log in to the admin panel with `admin@aurelia-atelier.local` / `Admin@123` and verify the order appears under **Orders**.
5. Log in as a customer with `customer@example.com` / `Customer@123` and check **My Account**.

---

## 7. Run the Automated Tests (Optional)

```powershell
cd C:\wamp64\www\garments-store
php artisan test
```

Tests use an isolated in-memory SQLite database and do **not** change your MySQL data. Expected result: `17 passed (133 assertions)`.

---

## 8. Common Problems & Fixes

| Problem | Fix |
|---|---|
| Page shows "404 Not Found" or only raw text | Make sure you open `/public`, not the project root. Check `rewrite_module` is enabled in Apache and restart WAMP. |
| Page looks unstyled / missing icons | Run `npm install` then `npm run build`. Check `public/build/manifest.json` exists. |
| `SQLSTATE[HY000] [1045] Access denied` | Check `DB_USERNAME` / `DB_PASSWORD` in `.env`, then run `php artisan config:clear`. |
| `SQLSTATE[42000] 1071 Specified key was too long` | Already handled by `Builder::defaultStringLength(191)` in `AppServiceProvider`. If you see this on an older DB, ensure MySQL uses `utf8mb4` and rerun `migrate:fresh --seed`. |
| `No application encryption key` | Run `php artisan key:generate`. |
| Changes to `.env` not taking effect | Run `php artisan config:clear` (and `php artisan cache:clear`). |
| Uploaded images not visible | Files go to `public/uploads/`. Ensure Apache can write to `public/uploads` and `storage/`. |
| Emails not arriving | Expected in demo mode (`MAIL_MAILER=log`). Check `storage/logs/laravel.log`; configure SMTP before launch. |

---

## 9. Resetting the Demo Data

To wipe all changes and restore the original 20-product demo store:

```powershell
php artisan migrate:fresh --seed --force
```

To regenerate the original demo SVG artwork:

```powershell
php scripts\generate-demo-images.php
```

---

## Next Steps

- Daily store operations: **[ADMIN_GUIDE.md](ADMIN_GUIDE.md)**
- Go live on shared hosting: **[CPANEL_DEPLOYMENT_GUIDE.md](CPANEL_DEPLOYMENT_GUIDE.md)**
- Before accepting real orders: **[PRODUCTION_CHECKLIST.md](PRODUCTION_CHECKLIST.md)**
