# cPanel Deployment Guide — Aurelia Atelier

This guide explains how to put the finished store on a cPanel shared-hosting account **without writing any code**. Everything you need is in `deploy/cpanel/`.

## Requirements on the Hosting Account

- cPanel with **MySQL Databases**, **phpMyAdmin**, **File Manager**, and **Domains**
- PHP **8.2 or newer** (select it in cPanel → **Select PHP Version**); enable extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `gd`, `zip`, `xml`
- Apache `mod_rewrite` (enabled by default on cPanel)
- An SSL certificate (cPanel → **SSL/TLS Status → AutoSSL**)

---

## Package Contents (`deploy/cpanel/`)

| File | What it is |
|---|---|
| `garments-store-cpanel.zip` | The complete Laravel application: PHP code, `vendor/` libraries, pre-compiled CSS/JS in `public/build/`, all 49 demo images, documentation, and a ready `.env` template. Excludes `node_modules/` and your local `.env`. |
| `garments_store.sql` | Database schema + demo data (catalog, admin user, settings, coupons, sample orders) for phpMyAdmin import. |
| `.env.cpanel.example` | Production `.env` template (already included as `.env` inside the ZIP). |
| `cpanel-setup.sh` | Optional helper if your host provides SSH. |
| `htaccess-public-html-root` | Optional rewrite file if your host will not let you change Document Root. |
| `README-CPANEL.txt` | Short checklist that ships inside the folder. |

---

## Step 1 — Create the MySQL Database

1. Log in to **cPanel → MySQL Databases**.
2. Under **Create New Database**, enter e.g. `cpaneluser_store` and click **Create Database**.
3. Under **Add New User**, create a user (e.g. `cpaneluser_shop`) with a strong password. Save the password somewhere safe.
4. Under **Add User To Database**, select the new user and database, click **Add**, and tick **ALL PRIVILEGES** → **Make Changes**.

---

## Step 2 — Import the Database

1. Open **cPanel → phpMyAdmin**.
2. Select your new database from the left sidebar.
3. Click the **Import** tab → **Choose File** → select `garments_store.sql` → click **Go**.
4. Wait for "Import has been successfully finished". You should see ~35 tables, including `users`, `products`, `product_variants`, `orders`, and `website_settings`.

> Only do this once. If you import again later, it will overwrite your demo data.

---

## Step 3 — Upload the Application

1. Open **cPanel → File Manager → Home directory**.
2. Click **Upload** and select `garments-store-cpanel.zip`.
3. When the upload finishes, right-click the ZIP → **Extract** → extract into Home (creates a `garments-store` folder).
4. You can delete the ZIP after extraction to save space.

The extracted folder will look like:

```
/home/youruser/garments-store/
├── app/  bootstrap/  config/  database/  public/  resources/  routes/  storage/  vendor/
├── .env
└── artisan
```

---

## Step 4 — Configure `.env`

In **File Manager**, open `/home/youruser/garments-store/.env` (use **Edit / Code Editor**), and change:

```dotenv
APP_NAME="Aurelia Atelier"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_DATABASE=cpaneluser_store
DB_USERNAME=cpaneluser_shop
DB_PASSWORD=your-strong-database-password

MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=orders@yourdomain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="orders@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

`APP_KEY` is already pre-filled in the ZIP. For extra security, if your host offers **cPanel → Terminal**, run:

```bash
cd ~/garments-store
php artisan key:generate
```

If you cannot run Terminal, the pre-filled key works fine.

**Email setup:** create a real mailbox under **cPanel → Email Accounts** (e.g. `orders@yourdomain.com`) and use those credentials for `MAIL_USERNAME` / `MAIL_PASSWORD`. If you leave `MAIL_MAILER=log`, order notifications will only be written to `storage/logs/laravel.log` and nobody will receive them.

---

## Step 5 — Point Your Domain to `public/`

**This is the most important step.** Laravel must never expose its project root to the web.

1. Go to **cPanel → Domains** (or **Addon Domains / Subdomains**).
2. Edit your domain's **Document Root** to:

```
garments-store/public
```

(or the full path `/home/youruser/garments-store/public`)

3. If cPanel only allows Document Root inside `public_html/`, either:
   - Move the extracted `garments-store` folder into `public_html/`, then set Document Root to `public_html/garments-store/public` **(recommended)**, **or**
   - Upload `htaccess-public-html-root` as `public_html/.htaccess` (only if the project is directly in `public_html/`), which forwards requests into `public/`.

4. Make sure **SSL / AutoSSL** is enabled and force HTTPS (cPanel → **Domains → Force HTTPS Redirect**).

---

## Step 6 — Permissions & Caches

In **File Manager**, right-click these folders → **Change Permissions → 775** (recursive if offered):

- `storage`
- `bootstrap/cache`
- `public/uploads`

If your host has **cPanel → Terminal**, finish with:

```bash
cd ~/garments-store
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

> Do **not** run `php artisan config:cache` while you are still editing `.env`; clear it with `php artisan config:clear` first whenever you change `.env`.

If you prefer no Terminal, the site works without these cache commands — Laravel will cache on demand.

---

## Step 7 — Test & Secure the Live Store

1. Open `https://yourdomain.com` — check the home page, images, and styling.
2. Open `https://yourdomain.com/shop` — confirm products and filters work.
3. Add an item, apply `WELCOME10` (needs ৳1,500+), and place a COD test order.
4. Open `https://yourdomain.com/admin/login` and log in with:

   | Field | Value |
   |---|---|
   | Email | `admin@aurelia-atelier.local` |
   | Password | `Admin@123` |

5. **Immediately after logging in:**
   - Go to **My Profile** and change the admin password.
   - Go to **Store Settings → Payments** and replace the demo bKash/Nagad/Bank Transfer instructions with your real merchant numbers/accounts.
   - Go to **Store Settings → General** and replace store address, phone, and email.
   - Replace demo banners, blog posts, testimonials, and FAQs with your own content.
   - Delete or disable demo coupons (`WELCOME10`, `FREESHIP`, `AURELIA500`) if you do not want to offer them.
6. Check **my account** order notification emails arrive at your test address.

---

## Troubleshooting

| Symptom | Cause / Fix |
|---|---|
| `500 Internal Server Error` | Usually `.env` permissions or missing `APP_KEY`. Check `storage/logs/laravel.log` in File Manager. Verify `.env` is readable and `APP_KEY=base64:...` is present. |
| `404 Not Found` on all pages | Document Root is not set to `public/`, or `mod_rewrite` is off. Also check URL has no `/public` prefix if Document Root already points to `public/`. |
| Unstyled page / broken icons | `public/build/manifest.json` is missing. Re-upload the ZIP (compiled assets are included), or run `npm install && npm run build` if you have SSH. |
| `SQLSTATE[28000] Access denied` | Wrong `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` in `.env`, or the DB user lacks privileges in cPanel → MySQL Databases. |
| `SQLSTATE[42S02] Base table not found` | Database was not imported. Re-import `garments_store.sql` in phpMyAdmin. |
| Uploaded images fail | `public/uploads` is not writable — set to `775`, or ask your host to disable PHP open_basedir restrictions for that path. |
| Emails not sending | Check SMTP host/port/username/password and that port 587 is open; try port 465 with `MAIL_ENCRYPTION=ssl`. |
| `.env` file not visible in File Manager | Enable **Show Hidden Files (dotfiles)** in File Manager → Settings. |

---

## Going Live Checklist

Before announcing your store, complete **[PRODUCTION_CHECKLIST.md](PRODUCTION_CHECKLIST.md)**.
