<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use App\Models\Role;
use App\Models\Shipment;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsersAndRbac();
        $attributes = $this->seedAttributes();
        $categories = $this->seedCategories();
        $brands = $this->seedBrands();
        $this->seedProducts($attributes, $categories, $brands);
        $this->seedShipping();
        $this->seedCoupons();
        $this->seedSettings();
        $this->seedContent();
        $this->seedSampleOrdersAndReviews();

        $this->command?->info('Aurelia Atelier demo data seeded successfully.');
    }

    private function seedUsersAndRbac(): void
    {
        $permissions = [
            ['Dashboard', 'dashboard', 'dashboard'], ['Products', 'products.manage', 'catalog'],
            ['Categories', 'categories.manage', 'catalog'], ['Attributes', 'attributes.manage', 'catalog'],
            ['Inventory', 'inventory.manage', 'catalog'], ['Orders', 'orders.manage', 'sales'],
            ['Payments', 'payments.manage', 'sales'], ['Coupons', 'coupons.manage', 'sales'],
            ['Returns', 'returns.manage', 'sales'], ['Customers', 'customers.manage', 'customers'],
            ['Shipping', 'shipping.manage', 'store'], ['Content', 'content.manage', 'content'],
            ['Reports', 'reports.view', 'reports'], ['Settings', 'settings.manage', 'settings'],
            ['Activity Logs', 'logs.view', 'settings'],
        ];
        foreach ($permissions as [$name, $slug, $module]) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $name, 'module' => $module]);
        }
        $adminRole = Role::updateOrCreate(['slug' => 'admin'], ['name' => 'Administrator']);
        $adminRole->permissions()->sync(Permission::pluck('id'));
        $staffRole = Role::updateOrCreate(['slug' => 'staff'], ['name' => 'Store Staff']);
        $staffRole->permissions()->sync(Permission::whereIn('slug', ['dashboard', 'orders.manage', 'products.manage', 'inventory.manage', 'customers.manage'])->pluck('id'));
        $custRole = Role::updateOrCreate(['slug' => 'customer'], ['name' => 'Customer']);

        $admin = User::updateOrCreate(['email' => 'admin@aurelia-atelier.local'], [
            'name' => 'Store Administrator', 'password' => Hash::make('Admin@123'),
            'role' => 'admin', 'phone' => '01700000001', 'is_active' => true,
        ]);
        $admin->roles()->sync([$adminRole->id]);

        $customer = User::updateOrCreate(['email' => 'customer@example.com'], [
            'name' => 'Demo Customer', 'password' => Hash::make('Customer@123'),
            'role' => 'customer', 'phone' => '01700000002', 'is_active' => true,
        ]);
        $customer->roles()->sync([$custRole->id]);
        Address::firstOrCreate(['user_id' => $customer->id, 'label' => 'Home'], [
            'full_name' => 'Demo Customer', 'phone' => '01700000002',
            'address_line_1' => 'House 12, Road 7, Dhanmondi', 'city' => 'Dhaka',
            'district' => 'Dhaka', 'postal_code' => '1205', 'is_default_shipping' => true, 'is_default_billing' => true,
        ]);

        foreach ([
            ['name' => 'Nadia Rahman', 'email' => 'nadia@example.com'],
            ['name' => 'Tanvir Ahmed', 'email' => 'tanvir@example.com'],
            ['name' => 'Sadia Islam', 'email' => 'sadia@example.com'],
        ] as $c) {
            $u = User::updateOrCreate(['email' => $c['email']], [
                'name' => $c['name'], 'password' => Hash::make('Customer@123'),
                'role' => 'customer', 'phone' => '01800000000', 'is_active' => true,
            ]);
            $u->roles()->sync([$custRole->id]);
        }
    }

    private function seedAttributes(): array
    {
        $size = Attribute::updateOrCreate(['slug' => 'size'], ['name' => 'Size', 'type' => 'size', 'is_filterable' => true]);
        $color = Attribute::updateOrCreate(['slug' => 'color'], ['name' => 'Color', 'type' => 'color', 'is_filterable' => true]);
        $material = Attribute::updateOrCreate(['slug' => 'material'], ['name' => 'Material', 'type' => 'material', 'is_filterable' => true]);

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];
        foreach ($sizes as $i => $s) {
            AttributeValue::updateOrCreate(['attribute_id' => $size->id, 'value' => $s], ['label' => $s, 'sort_order' => $i + 1]);
        }
        $colors = [
            ['Ivory', '#EDE6DA'], ['Charcoal', '#3A3A38'], ['Navy', '#2B3E56'],
            ['Olive', '#6E7A5B'], ['Sand', '#C8B396'], ['Terracotta', '#B26A4C'],
            ['Sage', '#8E9E8B'], ['Black', '#1B1A18'], ['White', '#F8F7F4'],
            ['Burgundy', '#7B3F49'], ['Sky Blue', '#9CB6C9'], ['Denim Blue', '#3D5A7A'],
        ];
        foreach ($colors as $i => [$label, $hex]) {
            AttributeValue::updateOrCreate(['attribute_id' => $color->id, 'value' => strtolower(str_replace(' ', '-', $label))],
                ['label' => $label, 'hex_code' => $hex, 'sort_order' => $i + 1]);
        }
        foreach (['100% Cotton', 'Linen Blend', 'Merino Wool', 'Selvedge Denim', 'Performance Polyester', 'Cotton Twill'] as $i => $m) {
            AttributeValue::updateOrCreate(['attribute_id' => $material->id, 'value' => strtolower(str_replace(['%', ' '], ['pct', '-'], $m))],
                ['label' => $m, 'sort_order' => $i + 1]);
        }

        return [
            'size' => $size, 'color' => $color, 'material' => $material,
            'sizes' => AttributeValue::where('attribute_id', $size->id)->orderBy('sort_order')->get(),
            'colors' => AttributeValue::where('attribute_id', $color->id)->orderBy('sort_order')->get(),
        ];
    }

    private function seedCategories(): array
    {
        $parents = [
            ['Men', 'men', 'men', '/images/banners/hero-2.svg'],
            ['Women', 'women', 'women', '/images/banners/hero-3.svg'],
            ['Kids', 'kids', 'kids', '/images/banners/promo-1.svg'],
            ['Accessories', 'accessories', 'all', '/images/products/linen-beret-cap.svg'],
            ['Custom Garments', 'custom-garments', 'all', '/images/banners/hero-1.svg'],
        ];
        $map = [];
        foreach ($parents as $i => [$name, $slug, $gender, $img]) {
            $map[$slug] = Category::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'gender' => $gender, 'image' => $img, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }
        $subs = [
            ['T-Shirts', 't-shirts', 'men', 'men'], ['Polo Shirts', 'polo-shirts', 'men', 'men'],
            ['Shirts', 'shirts', 'men', 'men'], ['Pants & Trousers', 'pants-trousers', 'men', 'men'],
            ['Jeans', 'jeans', 'men', 'men'], ['Jackets', 'jackets', 'men', 'men'],
            ['Hoodies', 'hoodies', 'men', 'men'], ['Sweaters', 'sweaters', 'men', 'men'],
            ['Sportswear', 'sportswear', 'men', 'men'],
            ['Dresses', 'dresses', 'women', 'women'], ['Women Tops', 'women-tops', 'women', 'women'],
            ['Women Outerwear', 'women-outerwear', 'women', 'women'], ['Women Bottoms', 'women-bottoms', 'women', 'women'],
            ['Kids Tops', 'kids-tops', 'kids', 'kids'], ['Kids Hoodies', 'kids-hoodies', 'kids', 'kids'],
            ['Hats & Caps', 'hats-caps', 'all', 'accessories'],
            ['Custom T-Shirts', 'custom-t-shirts', 'all', 'custom-garments'],
        ];
        foreach ($subs as $i => [$name, $slug, $gender, $parent]) {
            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'parent_id' => $map[$parent]->id, 'gender' => $gender,
                'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }
        return $map;
    }

    private function seedBrands(): array
    {
        $brands = [
            ['Aurelia Essentials', 'aurelia-essentials', 'Everyday essentials designed in-house.'],
            ['Atelier Studio', 'atelier-studio', 'Contemporary tailoring and relaxed layers.'],
            ['Northline', 'northline', 'Functional sportswear and outerwear.'],
            ['Solace Studio', 'solace-studio', 'Soft natural fabrics for all-day comfort.'],
        ];
        $map = [];
        foreach ($brands as [$name, $slug, $desc]) {
            $map[$slug] = Brand::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $desc, 'is_active' => true]);
        }
        return $map;
    }

    private function seedProducts(array $attributes, array $categories, array $brands): void
    {
        $sizes = $attributes['sizes'];
        $colors = $attributes['colors'];
        $colorByLabel = $colors->keyBy('label');

        // [slug, name, category_slug, gender, brand_slug, price, sale, featured, new, best, sizes, colors, material, fit, description]
        $catalog = [
            ['classic-cotton-tee', 'Classic Cotton Crew Tee', 't-shirts', 'men', 'aurelia-essentials', 890, 690, true, true, true, ['S','M','L','XL','XXL'], ['Ivory','Charcoal','Navy','Sage'], '100% Cotton', 'Regular Fit'],
            ['essential-polo', 'Essential Piqué Polo', 'polo-shirts', 'men', 'aurelia-essentials', 1250, null, false, true, false, ['S','M','L','XL','XXL'], ['Navy','White','Charcoal'], '100% Cotton', 'Regular Fit'],
            ['oxford-button-shirt', 'Oxford Button-Down Shirt', 'shirts', 'men', 'atelier-studio', 1850, 1490, true, false, true, ['S','M','L','XL','XXL'], ['Sky Blue','White','Sand'], '100% Cotton', 'Slim Fit'],
            ['slim-fit-chinos', 'Slim Fit Cotton Chinos', 'pants-trousers', 'men', 'atelier-studio', 2150, null, false, false, true, ['S','M','L','XL','XXL'], ['Sand','Olive','Charcoal'], 'Cotton Twill', 'Slim Fit'],
            ['raw-selvedge-jeans', 'Raw Selvedge Straight Jeans', 'jeans', 'men', 'northline', 2950, 2450, true, false, false, ['S','M','L','XL','XXL'], ['Denim Blue','Black'], 'Selvedge Denim', 'Straight Fit'],
            ['tailored-blazer', 'Tailored Single-Breasted Blazer', 'jackets', 'men', 'atelier-studio', 4890, 3990, true, true, false, ['S','M','L','XL'], ['Charcoal','Navy'], 'Linen Blend', 'Tailored Fit'],
            ['heavyweight-hoodie', 'Heavyweight Fleece Hoodie', 'hoodies', 'men', 'aurelia-essentials', 2290, 1890, false, true, true, ['S','M','L','XL','XXL'], ['Sage','Charcoal','Ivory'], '100% Cotton', 'Relaxed Fit'],
            ['merino-crew-sweater', 'Merino Crew Neck Sweater', 'sweaters', 'men', 'solace-studio', 2650, null, true, false, false, ['S','M','L','XL'], ['Terracotta','Olive','Navy'], 'Merino Wool', 'Regular Fit'],
            ['performance-training-tee', 'Performance Training Tee', 'sportswear', 'men', 'northline', 1190, 990, false, true, false, ['S','M','L','XL','XXL'], ['Charcoal','Sky Blue'], 'Performance Polyester', 'Athletic Fit'],
            ['linen-beret-cap', 'Linen Blend Beret Cap', 'hats-caps', 'all', 'solace-studio', 690, null, false, true, false, [null], ['Sand','Olive','Black'], 'Linen Blend', 'One Size'],
            ['kids-play-set', 'Kids Cotton Play Set', 'kids-tops', 'kids', 'aurelia-essentials', 990, 790, false, true, true, ['XS','S','M','L'], ['Sand','Sky Blue','Terracotta'], '100% Cotton', 'Regular Fit'],
            ['wrap-summer-dress', 'Wrap Summer Linen Dress', 'dresses', 'women', 'solace-studio', 2790, 2290, true, true, true, ['XS','S','M','L','XL'], ['Terracotta','Ivory','Burgundy'], 'Linen Blend', 'Relaxed Fit'],
            ['linen-relaxed-shirt', 'Linen Relaxed Shirt', 'women-tops', 'women', 'solace-studio', 1990, null, false, true, false, ['XS','S','M','L','XL'], ['Ivory','Sand','Sage'], 'Linen Blend', 'Relaxed Fit'],
            ['cropped-denim-jacket', 'Cropped Denim Jacket', 'women-outerwear', 'women', 'northline', 3450, 2890, true, false, false, ['XS','S','M','L','XL'], ['Denim Blue','Black'], 'Selvedge Denim', 'Boxy Fit'],
            ['knit-cardigan', 'Soft Knit Cardigan', 'women-tops', 'women', 'solace-studio', 2350, null, false, false, true, ['XS','S','M','L','XL'], ['Sand','Ivory','Burgundy'], 'Merino Wool', 'Relaxed Fit'],
            ['pleated-wide-trousers', 'Pleated Wide-Leg Trousers', 'women-bottoms', 'women', 'atelier-studio', 2250, 1850, false, true, false, ['XS','S','M','L','XL'], ['Charcoal','Sand','Olive'], 'Cotton Twill', 'Wide Fit'],
            ['striped-graphic-tee', 'Minimal Stripe Graphic Tee', 'women-tops', 'women', 'aurelia-essentials', 950, 750, false, true, false, ['XS','S','M','L','XL'], ['Ivory','White','Charcoal'], '100% Cotton', 'Relaxed Fit'],
            ['utility-overshirt', 'Utility Cotton Overshirt', 'jackets', 'men', 'northline', 2590, null, false, false, false, ['S','M','L','XL','XXL'], ['Olive','Sand','Charcoal'], 'Cotton Twill', 'Relaxed Fit'],
            ['athletic-joggers', 'Athletic Tapered Joggers', 'sportswear', 'men', 'northline', 1750, 1450, false, true, false, ['S','M','L','XL','XXL'], ['Charcoal','Navy'], 'Performance Polyester', 'Tapered Fit'],
            ['kids-cotton-hoodie', 'Kids Cotton Pullover Hoodie', 'kids-hoodies', 'kids', 'aurelia-essentials', 1290, 1050, false, true, false, ['XS','S','M','L'], ['Sage','Ivory','Sky Blue'], '100% Cotton', 'Regular Fit'],
        ];

        foreach ($catalog as $i => $row) {
            [$slug, $name, $catSlug, $gender, $brandSlug, $price, $sale, $feat, $new, $best, $sizeList, $colorList, $material, $fit] = $row;
            $category = Category::where('slug', $catSlug)->first();
            $product = Product::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'sku' => 'AA-' . strtoupper(substr(str_replace('-', '', $slug), 0, 6)) . '-' . ($i + 1),
                'short_description' => "Thoughtfully crafted {$name} in breathable {$material}. Designed for effortless everyday wear.",
                'description' => "<p>The {$name} from Aurelia Atelier combines considered tailoring with all-day comfort. Made from quality {$material} with a {$fit} silhouette, it pairs easily with your core wardrobe.</p><ul><li>Premium {$material} construction</li><li>{$fit} for a refined silhouette</li><li>Available in multiple sizes and colors</li><li>Machine wash cold, line dry</li></ul><p><em>Demo catalog item — all product details and imagery can be edited from the admin dashboard.</em></p>",
                'category_id' => $category->id,
                'subcategory_id' => null,
                'brand_id' => $brands[$brandSlug]->id,
                'regular_price' => $price,
                'sale_price' => $sale,
                'cost_price' => round($price * 0.45, 2),
                'status' => 'active',
                'is_featured' => $feat, 'is_new_arrival' => $new, 'is_best_seller' => $best,
                'gender' => $gender, 'material' => $material, 'fabric_type' => $material,
                'pattern' => 'Solid', 'fit_type' => $fit,
                'meta_title' => $name . ' | Aurelia Atelier',
                'meta_description' => "Shop the {$name} — {$fit} in {$material}. Free shipping available on qualifying orders.",
                'sold_count' => ($best ? rand(35, 90) : rand(4, 28)),
            ]);

            // Images
            ProductImage::updateOrCreate(['product_id' => $product->id, 'image_path' => '/images/products/' . $slug . '.svg'],
                ['alt_text' => $name, 'is_primary' => true, 'sort_order' => 0]);
            ProductImage::updateOrCreate(['product_id' => $product->id, 'image_path' => '/images/products/' . $slug . '-alt.svg'],
                ['alt_text' => $name . ' alternate view', 'is_primary' => false, 'sort_order' => 1]);

            // Link selected attribute values
            foreach ($sizeList as $s) {
                $sv = $sizes->firstWhere('value', $s);
                if ($sv) ProductAttribute::firstOrCreate(['product_id' => $product->id, 'attribute_value_id' => $sv->id], ['attribute_id' => $attributes['size']->id]);
            }
            foreach ($colorList as $c) {
                $cv = $colorByLabel->get($c);
                if ($cv) ProductAttribute::firstOrCreate(['product_id' => $product->id, 'attribute_value_id' => $cv->id], ['attribute_id' => $attributes['color']->id]);
            }

            // Generate variants (size x color)
            foreach ($sizeList as $sIdx => $s) {
                $sv = $sizes->firstWhere('value', $s);
                foreach ($colorList as $cIdx => $c) {
                    $cv = $colorByLabel->get($c);
                    $sku = $product->sku . '-' . ($s ?? 'OS') . '-' . strtoupper(substr($c, 0, 3));
                    $stock = (($i + $sIdx + $cIdx) % 11 === 0) ? 0 : rand(6, 22);
                    $variant = ProductVariant::updateOrCreate(['sku' => $sku], [
                        'product_id' => $product->id,
                        'size_value_id' => $sv?->id,
                        'color_value_id' => $cv?->id,
                        'price_adjustment' => in_array($s, ['XXL', 'XXXL']) ? 100 : 0,
                        'stock_quantity' => $stock,
                        'low_stock_threshold' => 5,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    private function seedShipping(): void
    {
        $dhaka = ShippingZone::updateOrCreate(['type' => 'inside_dhaka'], [
            'name' => 'Inside Dhaka', 'districts' => ['Dhaka'], 'estimated_days_min' => 1, 'estimated_days_max' => 3, 'is_active' => true,
        ]);
        $outside = ShippingZone::updateOrCreate(['type' => 'outside_dhaka'], [
            'name' => 'Outside Dhaka', 'districts' => ['Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal', 'Rangpur', 'Mymensingh', 'Cumilla', 'Gazipur', 'Narayanganj'],
            'estimated_days_min' => 3, 'estimated_days_max' => 6, 'is_active' => true,
        ]);
        ShippingRate::updateOrCreate(['shipping_zone_id' => $dhaka->id, 'name' => 'Standard Inside Dhaka'], [
            'charge' => 60, 'free_shipping_threshold' => 4000, 'is_active' => true,
        ]);
        ShippingRate::updateOrCreate(['shipping_zone_id' => $outside->id, 'name' => 'Standard Outside Dhaka'], [
            'charge' => 120, 'free_shipping_threshold' => 5000, 'is_active' => true,
        ]);
    }

    private function seedCoupons(): void
    {
        Coupon::updateOrCreate(['code' => 'WELCOME10'], [
            'type' => 'percentage', 'value' => 10, 'min_order_amount' => 1500, 'max_discount' => 500,
            'usage_limit' => 1000, 'per_customer_limit' => 3, 'is_active' => true, 'starts_at' => now()->subDays(10), 'expires_at' => now()->addYear(),
        ]);
        Coupon::updateOrCreate(['code' => 'FREESHIP'], [
            'type' => 'free_shipping', 'value' => 0, 'min_order_amount' => 2500,
            'is_free_shipping' => true, 'usage_limit' => 500, 'is_active' => true, 'expires_at' => now()->addYear(),
        ]);
        Coupon::updateOrCreate(['code' => 'AURELIA500'], [
            'type' => 'fixed', 'value' => 500, 'min_order_amount' => 4000,
            'usage_limit' => 200, 'per_customer_limit' => 1, 'is_active' => true, 'expires_at' => now()->addMonths(6),
        ]);
    }

    private function seedSettings(): void
    {
        $settings = [
            ['store_name', 'Aurelia Atelier', 'general', 'text', 'Store Name'],
            ['store_tagline', 'Considered essentials for modern living', 'general', 'text', 'Store Tagline'],
            ['store_logo', '', 'general', 'image', 'Store Logo'],
            ['store_favicon', '', 'general', 'image', 'Favicon'],
            ['store_address', 'House 12, Road 7, Dhanmondi, Dhaka 1205, Bangladesh', 'general', 'textarea', 'Store Address'],
            ['store_phone', '+880 1700-000001', 'general', 'text', 'Store Phone'],
            ['store_email', 'hello@aurelia-atelier.local', 'general', 'text', 'Store Email'],
            ['store_hours', 'Sat – Thu: 10:00 AM – 8:00 PM', 'general', 'text', 'Business Hours'],
            ['facebook_url', 'https://facebook.com', 'social', 'text', 'Facebook URL'],
            ['instagram_url', 'https://instagram.com', 'social', 'text', 'Instagram URL'],
            ['youtube_url', 'https://youtube.com', 'social', 'text', 'YouTube URL'],
            ['currency_code', 'BDT', 'store', 'text', 'Currency Code'],
            ['currency_symbol', '৳', 'store', 'text', 'Currency Symbol'],
            ['tax_rate', '0', 'store', 'text', 'Tax Rate (%)'],
            ['free_shipping_threshold', '4000', 'shipping', 'text', 'Global Free Shipping Threshold'],
            ['estimated_delivery', 'Inside Dhaka: 1–3 days · Outside Dhaka: 3–6 days', 'shipping', 'text', 'Estimated Delivery'],
            ['payment_instructions_cod', 'Pay in cash when your order arrives at your doorstep. Please keep the exact amount ready.', 'payments', 'textarea', 'Cash on Delivery Instructions'],
            ['payment_instructions_bkash', 'DEMO INSTRUCTIONS: Send the order total to bKash merchant number 01700-000001 (Demo Merchant) and submit your Transaction ID at checkout. An administrator will verify the transaction before processing your order. No live bKash API is connected.', 'payments', 'textarea', 'bKash Instructions'],
            ['payment_instructions_nagad', 'DEMO INSTRUCTIONS: Send the order total to Nagad merchant number 01700-000001 (Demo Merchant) and submit your Transaction ID at checkout. An administrator will verify manually. No live Nagad API is connected.', 'payments', 'textarea', 'Nagad Instructions'],
            ['payment_instructions_bank_transfer', 'DEMO INSTRUCTIONS: Transfer to Aurelia Atelier Demo Account, Bank: Example Bank, A/C: 1000-0000-0001, Branch: Dhanmondi. Include your order number as reference and submit the transaction reference at checkout.', 'payments', 'textarea', 'Bank Transfer Instructions'],
            ['payment_instructions_gateway', 'Online gateway is integration-ready but not active. Credentials and sandbox testing are required before enabling live payments. Please choose Cash on Delivery or a manual method.', 'payments', 'textarea', 'Online Gateway Instructions'],
            ['gateway_enabled', '0', 'payments', 'boolean', 'Enable Online Gateway (requires credentials)'],
            ['smtp_configured', '0', 'email', 'boolean', 'SMTP Configured'],
            ['meta_title', 'Aurelia Atelier | Modern Garments & Essentials', 'seo', 'text', 'Default Meta Title'],
            ['meta_description', 'Discover thoughtfully crafted men, women and kids garments at Aurelia Atelier.', 'seo', 'textarea', 'Default Meta Description'],
            ['announcement_text', 'Complimentary shipping on orders over ৳4,000 · Use WELCOME10 for 10% off', 'general', 'text', 'Announcement Text'],
            ['demo_notice', 'Demo store: sample products, artwork and orders. Manual payments require admin verification; no live payment gateway is active.', 'general', 'textarea', 'Demo Notice'],
        ];
        foreach ($settings as [$key, $value, $group, $type, $label]) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group, 'type' => $type, 'label' => $label]);
        }
    }

    private function seedContent(): void
    {
        foreach ([
            ['The New Season', 'Considered essentials, tailored for every day.', 'New Collection', 'Shop New Arrivals', '/new-arrivals', '/images/banners/hero-1.svg', 'hero'],
            ['Modern Tailoring', 'Refined silhouettes with effortless comfort.', 'Editorial', 'Explore Men', '/mens-collection', '/images/banners/hero-2.svg', 'hero'],
            ['Weekend Edit', 'Soft layers and relaxed staples.', 'Featured', 'Shop Women', '/womens-collection', '/images/banners/hero-3.svg', 'hero'],
            ['Essential Layers', 'Build your core wardrobe.', 'Promotion', 'Shop All', '/products', '/images/banners/promo-1.svg', 'promo'],
            ['Everyday Denim', 'Crafted for movement.', 'Collection', 'Shop Jeans', '/products?category=jeans', '/images/banners/promo-2.svg', 'promo'],
        ] as $i => [$t, $s, $e, $bt, $bl, $img, $pos]) {
            Banner::updateOrCreate(['title' => $t], [
                'subtitle' => $s, 'eyebrow' => $e, 'button_text' => $bt, 'button_link' => $bl,
                'image_path' => $img, 'position' => $pos, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        $pages = [
            ['About Us', 'about-us', '<h2>Our Story</h2><p>Aurelia Atelier is an original demo fashion brand created for this e-commerce application. We focus on considered essentials, clean tailoring and honest materials for men, women and children.</p><h3>What We Stand For</h3><ul><li>Thoughtful design and timeless silhouettes</li><li>Transparent sizing, color and stock information</li><li>Responsive customer support</li></ul><p><em>All brand content, product descriptions and imagery in this installation are sample demo material and can be managed from the admin dashboard.</em></p>'],
            ['Contact Us', 'contact-us', '<h2>Get in Touch</h2><p>Have a question about sizing, an order or delivery? Reach out using the contact form or the details below.</p><p><strong>Address:</strong> House 12, Road 7, Dhanmondi, Dhaka 1205, Bangladesh<br><strong>Email:</strong> hello@aurelia-atelier.local<br><strong>Phone:</strong> +880 1700-000001<br><strong>Hours:</strong> Sat – Thu, 10:00 AM – 8:00 PM</p>'],
            ['FAQ', 'faq', '<h2>Frequently Asked Questions</h2><p>Find answers about sizing, shipping, payments and returns below, or visit our detailed policy pages.</p>'],
            ['Shipping Policy', 'shipping-policy', '<h2>Shipping &amp; Delivery</h2><p>We deliver across Bangladesh with district-based shipping charges configured by our administrators.</p><ul><li><strong>Inside Dhaka:</strong> ৳60, estimated 1–3 business days</li><li><strong>Outside Dhaka:</strong> ৳120, estimated 3–6 business days</li><li><strong>Free shipping:</strong> Orders of ৳4,000 or more (Inside Dhaka) and ৳5,000 or more (Outside Dhaka), or with a valid free-shipping coupon</li></ul><p>Every order receives a unique tracking number once placed. Delivery timelines are estimates and may vary during holidays.</p>'],
            ['Return & Refund Policy', 'return-refund-policy', '<h2>Returns &amp; Refunds</h2><p>We accept return requests within 7 days of delivery for unworn items with original tags and packaging.</p><ol><li>Submit a return request from your customer dashboard with your order number and reason.</li><li>Our team reviews and approves the request.</li><li>Once the item is received and inspected, a refund is recorded against your original payment method.</li></ol><p>For Cash on Delivery orders, refunds are processed via bank transfer or mobile payment after verification. Refund records are maintained by the admin team.</p>'],
            ['Privacy Policy', 'privacy-policy', '<h2>Privacy Policy</h2><p>We collect only the information needed to process your orders: name, email, phone, delivery address and order history. Passwords are stored using secure one-way hashing. We never store raw payment card details.</p><p>Your data is never sold. Contact information is used for order updates and, if you subscribe, occasional newsletter messages.</p>'],
            ['Terms and Conditions', 'terms-and-conditions', '<h2>Terms &amp; Conditions</h2><p>By placing an order you confirm that the information provided is accurate and that you are authorized to purchase. Product availability and prices are subject to change; orders are confirmed only after stock verification at checkout.</p><p>This is a demonstration storefront. Manual payment instructions are samples and require administrator verification. No live payment gateway is active.</p>'],
        ];
        foreach ($pages as [$title, $slug, $content]) {
            Page::updateOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content, 'meta_title' => $title . ' | Aurelia Atelier', 'is_active' => true]);
        }

        foreach ([
            ['Sizing & Fit', 'How do I choose my size?', 'Each product page lists available sizes and colors with live stock. Select your size and color before adding to cart; unavailable variations are disabled. If you are between sizes, we recommend sizing up for a relaxed fit.'],
            ['Sizing & Fit', 'Can I order a custom size?', 'A custom garments category is included. For custom orders, please contact us with your measurements and requirements through the Contact Us page.'],
            ['Orders', 'How do I track my order?', 'Log in to your dashboard and open My Orders to view status and tracking number. Order status updates from Pending through Delivered are shown in your order details.'],
            ['Payments', 'Which payment methods are available?', 'Cash on Delivery, bKash, Nagad and Bank Transfer are configurable manual methods. Online Payment Gateway is integration-ready but not active until credentials and sandbox testing are completed. Manual payments require admin verification.'],
            ['Shipping', 'How much is delivery?', 'Inside Dhaka ৳60 and Outside Dhaka ৳120 by default. Free shipping applies above the configured thresholds. Administrators can manage all zones and charges.'],
            ['Returns', 'How do I request a return?', 'Open your order in My Orders and submit a return request with the reason. Our team will review and record the refund once approved.'],
        ] as $i => [$cat, $q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['category' => $cat, 'answer' => $a, 'sort_order' => $i + 1, 'is_active' => true]);
        }

        foreach ([
            ['Ayesha K.', 'Verified Customer', 'The fabric quality and fit exceeded my expectations. Delivery to Dhanmondi was quick and nicely packaged.'],
            ['Rafiul H.', 'Verified Customer', 'Easy to pick the exact size and color, and the order tracking kept me informed at every step.'],
            ['Mim C.', 'Verified Customer', 'Clean, elegant essentials that work for the office and weekends. Great value.'],
        ] as $i => [$name, $role, $content]) {
            Testimonial::updateOrCreate(['name' => $name], ['role' => $role, 'content' => $content, 'rating' => 5, 'is_active' => true]);
        }

        foreach ([
            ['Choosing the Right Fabric for Every Season', 'Fabric', '/images/blog/fabric.svg', '<p>From breathable cotton to cool linen and warm merino, understanding fabric helps you build a wardrobe that lasts. Look for fabric details on every product page before choosing.</p>'],
            ['Inside the Atelier: Thoughtful Essentials', 'Journal', '/images/blog/atelier.svg', '<p>Our design philosophy centers on refined proportions, honest materials and versatile color palettes that mix effortlessly.</p>'],
            ['Garment Care Guide', 'Care', '/images/blog/care.svg', '<p>Wash cold, dry in shade and store knitwear folded. Small habits keep your garments looking new season after season.</p>'],
        ] as [$title, $cat, $img, $content]) {
            BlogPost::updateOrCreate(['slug' => \Illuminate\Support\Str::slug($title)], [
                'title' => $title, 'category' => $cat, 'excerpt' => strip_tags(substr($content, 0, 140)) . '…',
                'content' => $content, 'image_path' => $img, 'status' => 'published', 'published_at' => now(),
            ]);
        }

        ContactMessage::firstOrCreate(['email' => 'demo@inquiry.local'], [
            'name' => 'Demo Visitor', 'subject' => 'Sample inquiry', 'message' => 'This is a sample contact message for demonstration purposes.', 'status' => 'new',
        ]);
    }

    private function seedSampleOrdersAndReviews(): void
    {
        $customer = User::where('email', 'customer@example.com')->first();
        if (!$customer) return;
        $variants = ProductVariant::with('product', 'sizeValue', 'colorValue')->where('stock_quantity', '>', 10)->limit(2)->get();
        if ($variants->count() < 2) return;

        foreach ([
            ['AA-DEMO-0001', 'delivered', 'paid', 'cod', 1],
            ['AA-DEMO-0002', 'shipped', 'awaiting_verification', 'bkash', 2],
        ] as [$number, $status, $payStatus, $method, $qty]) {
            if (Order::where('order_number', $number)->exists()) continue;
            $v = $variants->first();
            $unit = $v->product->effective_price + $v->price_adjustment;
            $sub = $unit * $qty;
            $ship = 60;
            $order = Order::create([
                'order_number' => $number, 'user_id' => $customer->id, 'status' => $status,
                'payment_status' => $payStatus, 'shipping_status' => $status,
                'payment_method' => $method, 'subtotal' => $sub, 'discount_amount' => 0,
                'shipping_charge' => $ship, 'tax_amount' => 0, 'total' => $sub + $ship,
                'shipping_name' => $customer->name, 'shipping_email' => $customer->email,
                'shipping_phone' => '01700000002', 'shipping_address' => 'House 12, Road 7, Dhanmondi',
                'shipping_city' => 'Dhaka', 'shipping_district' => 'Dhaka', 'shipping_postal_code' => '1205',
                'tracking_number' => 'TRKDEMO' . substr($number, -4), 'placed_at' => now()->subDays(3),
            ]);
            $img = $v->product->images()->where('is_primary', true)->first();
            OrderItem::create([
                'order_id' => $order->id, 'product_id' => $v->product_id, 'product_variant_id' => $v->id,
                'product_name' => $v->product->name, 'sku' => $v->sku,
                'size_label' => $v->sizeValue?->display_label, 'color_label' => $v->colorValue?->display_label,
                'color_hex' => $v->colorValue?->hex_code, 'image_path' => $img?->image_path,
                'unit_price' => $unit, 'quantity' => $qty, 'line_total' => $sub,
            ]);
            Payment::create(['order_id' => $order->id, 'method' => $method, 'status' => $payStatus,
                'amount' => $sub + $ship, 'transaction_reference' => $method === 'bkash' ? 'DEMO-BKASH-998877' : null,
                'instructions' => aa_setting('payment_instructions_' . $method)]);
            Shipment::create(['order_id' => $order->id, 'carrier' => 'Aurelia Express',
                'tracking_number' => $order->tracking_number, 'status' => $status,
                'shipped_at' => now()->subDays(1), 'delivered_at' => $status === 'delivered' ? now()->subHours(6) : null]);

            if ($status === 'delivered') {
                ProductReview::firstOrCreate(['product_id' => $v->product_id, 'user_id' => $customer->id, 'order_id' => $order->id], [
                    'rating' => 5, 'title' => 'Excellent quality', 'comment' => 'Great fabric and true-to-size fit. Would happily order again.',
                    'is_verified_purchase' => true, 'status' => 'approved',
                ]);
            }
        }
    }
}
