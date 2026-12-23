# Database Setup — Aurelia Atelier

## 1. Connection Settings

Local WAMP `.env` example:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=garments_store
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL:

```sql
CREATE DATABASE garments_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use phpMyAdmin: **Databases → Create database → `garments_store`**.

> **Important for old MySQL/MariaDB:** the app sets `Builder::defaultStringLength(191)` in `app/Providers/AppServiceProvider.php` so indexed `varchar` columns stay below the 1000-byte InnoDB key limit. Do not remove this line.

---

## 2. Migrations

Run:

```powershell
php artisan migrate --seed --force
```

To wipe and rebuild the demo database:

```powershell
php artisan migrate:fresh --seed --force
```

Migration files (in order):

| Migration | Tables |
|---|---|
| Default Laravel `0001_01_01_*` | `users`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `personal_access_tokens` |
| `2026_01_01_000001_create_users_and_rbac_tables` | `roles`, `permissions`, `role_permissions`, `user_roles`, plus profile fields on `users` |
| `2026_01_01_000002_create_catalog_tables` | `categories`, `brands`, `attributes`, `attribute_values`, `products`, `product_images`, `product_variants`, `product_attribute_values` |
| `2026_01_01_000003_create_cart_wishlist_address_tables` | `carts`, `cart_items`, `wishlists`, `addresses` |
| `2026_01_01_000004_create_shipping_and_coupon_tables` | `shipping_zones`, `shipping_rates`, `coupons`, `coupon_usages` |
| `2026_01_01_000005_create_order_tables` | `orders`, `order_items`, `payments`, `shipments`, `return_requests`, `refunds`, `inventory_movements` |
| `2026_01_01_000006_create_engagement_tables` | `product_reviews`, `newsletter_subscribers` |
| `2026_01_01_000007_create_content_tables` | `banners`, `pages`, `blog_posts`, `testimonials`, `faqs`, `contact_messages`, `website_settings`, `activity_logs` |

---

## 3. Demo Data (Seeder)

`DatabaseSeeder` inserts:

- 15 permissions and 3 roles (Administrator, Store Staff, Customer)
- 2 users: admin (`admin@aurelia-atelier.local` / `Admin@123`), customer (`customer@example.com` / `Customer@123`)
- 8 attributes (Size, Color, Material, Fabric, Pattern, Fit, Gender, Custom) with values including hex color codes
- 22 categories (parent + subcategories), 6 brands
- 20 products with 257 individual size × color variants (each with its own SKU, stock, and price adjustment) and product images
- 3 shipping zones (Inside Dhaka, Outside Dhaka, International) with rate tiers and free-shipping thresholds
- Coupons `WELCOME10`, `FREESHIP`, `AURELIA500`
- 27 store settings, 5 banners, 5 content pages, 3 blog posts, 4 testimonials, 8 FAQs, sample orders/reviews/messages

The seeder uses `updateOrCreate` so it can be re-run safely without duplicating core demo records.

---

## 4. How Inventory Works

Each sellable combination is a row in **`product_variants`**, e.g. `Classic Cotton Tee / Size S / Charcoal`, with:

- unique `sku`
- `stock_quantity`
- `low_stock_threshold`
- `price_adjustment` (added to the product's effective price)
- `is_active`

When an order is placed (`OrderService::place`), inside a single DB transaction:

1. All ordered variant rows are locked with `lockForUpdate()`.
2. Stock is verified; if insufficient, the order is rejected with a clear message.
3. `stock_quantity` is decremented and an `inventory_movements` row (`type = out`) is written.
4. `products.sold_count` is incremented.
5. On admin cancellation, stock is incremented back and an `inventory_movements` row (`type = in`) is written.

---

## 5. Order & Payment Records

| Table | Purpose |
|---|---|
| `orders` | Order number, status, shipping/billing address, totals, coupon, tracking number |
| `order_items` | Snapshot of product name, SKU, size/color labels, unit price, quantity |
| `payments` | Method, amount, transaction reference, sender number, verification status |
| `shipments` | Carrier, tracking number, shipped/delivered timestamps |
| `return_requests` | Customer return reason, description, status, admin note |
| `refunds` | Recorded refunds with amount, method, reference, status |
| `activity_logs` | Admin/user actions with IP address and timestamp |

**Payment status rules:** COD starts as `pending`; manual bKash/Nagad/Bank Transfer start as `awaiting_verification`; an administrator must explicitly change them to `paid`. Online gateway is disabled (`gateway_enabled = 0`) until configured.

---

## 6. Backup & Restore (Local)

**Backup** (run from project folder):

```powershell
& "C:\wamp64\bin\mysql\mysql9.1.0\bin\mysqldump.exe" -u root garments_store > backup.sql
```

**Restore:**

```powershell
& "C:\wamp64\bin\mysql\mysql9.1.0\bin\mysql.exe" -u root garments_store < backup.sql
```

On cPanel, use **phpMyAdmin → Export / Import**. A ready-to-import SQL dump is included in `deploy/cpanel/garments_store.sql`.

---

## 7. Useful Commands

```powershell
php artisan migrate:status          # See which migrations ran
php artisan db:seed --force         # Re-run seeder only
php artisan migrate:fresh --seed --force   # Full demo reset
php artisan tinker                  # Interactive database console
```
