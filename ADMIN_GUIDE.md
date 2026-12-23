# Admin Guide — Aurelia Atelier

A plain-English guide to running the store day to day. No technical knowledge needed.

**Admin login:** `http://localhost/garments-store/public/admin/login`  
**Demo credentials:** `admin@aurelia-atelier.local` / `Admin@123`  
*(Change this password immediately before going live — see **My Profile**.)*

---

## 1. First Things to Do Before Taking Real Orders

1. **Admin → Store Settings → General:** change store name, address, phone, email, business hours, announcement text.
2. **Admin → Store Settings → Payments:** replace the demo bKash/Nagad/Bank Transfer instructions with your real merchant numbers and bank account details. Leave `Enable Online Gateway` set to **Disabled / No** unless a developer has connected a real gateway.
3. **Admin → Store Settings → Shipping:** review the zones and rates (Inside Dhaka, Outside Dhaka, International) and edit charges, free-shipping thresholds, and estimated days.
4. **Admin → Store Settings → Email / SEO:** configure SMTP and the default meta title/description (see `PRODUCTION_CHECKLIST.md`).
5. **Admin → Banners, Pages, Journal, Testimonials, FAQs:** replace demo text with your own content.

---

## 2. Adding a Product (Step by Step)

1. Go to **Catalog → Products → New Product**.
2. Fill in:
   - **Name**, **SKU** (leave blank to auto-generate), short and full description
   - **Category** (required), **Subcategory**, **Brand**
   - **Regular Price** (required), **Sale Price** (optional, must be lower), **Cost Price** (optional)
   - **Status**: `active` (visible), `draft`, or `archived`
   - **Gender** (Men / Women / Kids / All), Material, Fabric, Pattern, Fit
   - SEO meta title & description (optional)
3. **Variations:** tick one or more **Sizes** and **Colors**. The page automatically builds a matrix of every size × color combination. For each generated row you can set:
   - **Stock quantity** (each combination has its own inventory)
   - **Price adjustment** (e.g. `+100` for XXL, or `-50` for a clearance color)
   - **Active** checkbox
4. **Product images:** upload one or more JPG/PNG/WEBP/GIF images (max 3 MB each). The first image becomes the main photo. You can remove an existing image using its **Remove** button.
5. Click **Create Product**.

> Tip: to add a new size or color option, go to **Catalog → Attributes**, open Size or Color, and add a value (for colors, set the hex code like `#2C3E50` so the color swatch displays correctly).

---

## 3. Managing Stock

- **Catalog → Inventory** lists every size/color variant with its current stock and low-stock alert level.
- Use the search box to find a product or SKU; filter by **Low Stock** or **Out of Stock**.
- To adjust stock, type the new quantity (and optional note) in the row and click **Save Adjustment**. Every change appears in **Recent Stock Movements** with who made it and when.
- Stock is automatically reduced when a customer places an order, and automatically restored if you cancel that order.

---

## 4. Processing an Order

1. Go to **Sales → Orders**. Click the order number to open the full detail page (items, sizes/colors, address, payment, shipment, timeline).
2. Check the payment:
   - For **Cash on Delivery**, payment stays `pending` until the courier collects cash.
   - For **bKash / Nagad / Bank Transfer**, go to **Sales → Payments**, find the order, enter the **Transaction Reference** provided by the customer, and set status to **Paid** only after you confirm receipt in your own account. Never mark a manual payment paid without verifying it.
3. Change the order status as it progresses:

| Status | When to use |
|---|---|
| `pending` | Order just placed |
| `processing` | Payment confirmed (or COD accepted), preparing the package |
| `shipped` | Handed to courier (shipment record updated automatically) |
| `out_for_delivery` | Courier is on the way |
| `delivered` | Customer received the order |
| `cancelled` | Order cancelled — **stock is automatically returned** |
| `returned` / `refunded` | Customer returned items / money sent back |

4. Use **Print / Invoice** on the order page for packing slips.

---

## 5. Returns & Refunds

- Customers can submit a return request from **My Account → Orders**.
- Review them under **Sales → Returns**. Set status to `approved`, `rejected`, or `completed` and add an internal note.
- To record money sent back, go to **Sales → Refunds → Record a Refund**, choose the order, amount, method, status, and reference.

---

## 6. Coupons

**Sales → Coupons → New Coupon**

| Field | Meaning |
|---|---|
| Code | Customer enters this at checkout (e.g. `EID15`) |
| Type | `percentage` (%), `fixed` (৳ amount), or `free_shipping` |
| Value | Discount value (for percentage/fixed) |
| Min Order Amount | Minimum cart subtotal required |
| Max Discount | Cap for percentage discounts |
| Usage Limit | Total number of times the coupon can be used |
| Per Customer Limit | How many times one customer/guest may use it |
| Applicable Category / Product | Restrict to a category or single product (blank = all) |
| Starts At / Expires At | Optional date window |
| Also grant free shipping | Check to waive shipping as well |
| Active | Uncheck to pause without deleting |

---

## 7. Shipping Zones & Rates

**Configuration → Shipping & Zones**

- A **zone** groups districts (comma-separated list, e.g. `Dhaka`) and sets estimated delivery days.
- Each zone has one or more **rates** with a charge, optional `Free Above` threshold, and optional min/max order amount range.
- The checkout automatically picks the matching zone from the customer's selected district and calculates shipping. Enable/disable a zone with its **Activate / Deactivate** button.

---

## 8. Content & Customer Care

| Menu | What you can do |
|---|---|
| **Banners & Sliders** | Edit home page hero and promo banners, upload images, control order and active state |
| **Content Pages** | Create/edit About, Privacy, Terms, or custom pages (HTML allowed); preview with the eye icon |
| **Journal** | Publish blog posts with images and excerpts |
| **Testimonials / FAQs** | Manage customer quotes and help-center questions |
| **Product Reviews** | Approve, reject, or set reviews back to pending |
| **Contact Messages** | Read messages from the contact form, add an internal reply note, mark as replied/archived |
| **Customers** | Search customers, view order history and addresses, activate/deactivate accounts |
| **Reports & Analytics** | Filter by date range; see revenue, orders, units sold, sales by status/category, top products, top customers, low-stock variants |
| **Activity Logs** | Audit trail of admin actions with user and IP |

---

## 9. Roles & Permissions

- **Administrator**: full access to every section.
- **Store Staff**: dashboard, products, inventory, orders, customers (no settings/reports/finance).
- **Customer**: storefront account only; cannot enter `/admin`.

Staff accounts can be created by a developer via `php artisan tinker` or by assigning the `staff` role. Every admin menu item is hidden if the logged-in user lacks its permission, and the server enforces permissions on every route.

---

## 10. Daily Routine Checklist

1. Check **Dashboard** for pending orders and low stock.
2. Verify new manual payments under **Payments**.
3. Process and ship pending orders; update statuses.
4. Moderate new product reviews and contact messages.
5. Review **Reports** weekly and restock best sellers.
