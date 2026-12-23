# Production Launch Checklist — Aurelia Atelier

Work through every item before accepting real customer orders.

## 1. Security & Credentials
- [ ] Change the admin password (`admin@aurelia-atelier.local` / `Admin@123`) in **Admin → My Profile**.
- [ ] Delete or disable any demo-only accounts and staff accounts that are not in use.
- [ ] Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- [ ] Generate a fresh `APP_KEY` (`php artisan key:generate`).
- [ ] Enable HTTPS / SSL and force redirect HTTP → HTTPS.
- [ ] Verify `SESSION_SECURE_COOKIE` behavior under HTTPS (set `SESSION_SECURE_COOKIE=true` in `.env` if needed).
- [ ] Confirm `.env`, `storage/`, `bootstrap/cache/`, and project source files are **not** web-accessible (Document Root = `public/` only).
- [ ] Set `storage`, `bootstrap/cache`, and `public/uploads` permissions to `775` (never `777`).
- [ ] Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.

## 2. Real Store Information
- [ ] **Store Settings → General:** store name, tagline, address, phone, email, business hours, social URLs.
- [ ] **Store Settings → Payments:** replace demo bKash/Nagad/Bank Transfer instructions with real merchant numbers, accounts, and instructions.
- [ ] **Store Settings → Payments:** keep `Enable Online Gateway` = **Off** until a real gateway is integrated and tested.
- [ ] **Store Settings → Shipping:** verify district lists, zone rates, free-shipping thresholds, and estimated delivery times.
- [ ] **Store Settings → Email / SEO:** set real meta title, description, keywords, and social image.
- [ ] Replace all 5 demo banners, 5 content pages, 3 blog posts, 4 testimonials, and 8 FAQs.
- [ ] Remove or adjust demo coupons (`WELCOME10`, `FREESHIP`, `AURELIA500`) and demo products/orders/reviews.
- [ ] Upload your real logo and favicon in **Store Settings → General**.

## 3. Email & Notifications
- [ ] Create a real mailbox (e.g. `orders@yourdomain.com`) and set `MAIL_MAILER=smtp` with correct `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`.
- [ ] Place a test order and confirm both the customer confirmation email and the store notification email arrive.
- [ ] Check spam folder and SPF/DKIM records for your domain.

## 4. Catalog & Inventory
- [ ] Confirm every active product has at least one active size/color variant with correct SKU, price, and stock.
- [ ] Run **Admin → Inventory** and review low-stock/out-of-stock alerts; set realistic `low_stock_threshold` values.
- [ ] Remove demo SVG images that are still attached to products if you have replaced them.

## 5. Order & Payment Operations
- [ ] Place one real test order for each enabled manual payment method.
- [ ] Verify manual payment funds in your own bKash/Nagad/bank account **before** marking `paid` in **Admin → Payments**.
- [ ] Walk through statuses pending → processing → shipped → delivered, confirm tracking number appears, and verify cancellation returns stock.
- [ ] Test one return request and one refund record (or disable returns if you do not offer them).
- [ ] Confirm invoices print cleanly from both admin and customer account.

## 6. Technical Verification
- [ ] `php artisan test` passes (17 tests, 133 assertions).
- [ ] `php artisan route:list` loads without errors.
- [ ] `public/build/manifest.json` exists and all assets load over HTTPS with no mixed-content warnings.
- [ ] `sitemap.xml` and `robots.txt` are reachable and sitemap URL matches your live domain.
- [ ] Run a backup of both files and database before launch and schedule regular backups (cPanel → Backup Wizard).

## 7. Legal & Compliance
- [ ] Update **Privacy Policy** and **Terms & Conditions** with your real business details.
- [ ] Update **Shipping Policy** and **Return & Refund Policy** to match your actual operations.
- [ ] Add your trade license / business information where required.

---

### Payment Gateway Integration (Future)

The checkout supports an online payment gateway slot (`payment_method = gateway`), but it is **disabled by default** (`gateway_enabled = 0`) and never fakes a successful payment. To activate it later, a developer must:

1. Add a real gateway SDK (e.g. bKash / Nagad / SSLCommerz / Stripe) in `app/Services/`.
2. Store credentials in `.env` (never in source code).
3. Implement a signed webhook/callback that verifies the transaction with the gateway before calling the order/payment confirmation method.
4. Test in sandbox mode, then set `gateway_enabled = 1` in **Admin → Store Settings → Payments**.
