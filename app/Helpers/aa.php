<?php

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

if (!function_exists('aa_setting')) {
    function aa_setting(string $key, $default = null)
    {
        return WebsiteSetting::get($key, $default);
    }
}

if (!function_exists('aa_currency')) {
    function aa_currency($amount): string
    {
        $symbol = aa_setting('currency_symbol', '৳');
        return $symbol . number_format((float) $amount, 0);
    }
}

if (!function_exists('aa_status_badge')) {
    function aa_status_badge(string $status): string
    {
        $label = ucwords(str_replace('_', ' ', $status));
        return '<span class="status-pill status-' . e($status) . '">' . e($label) . '</span>';
    }
}

if (!function_exists('aa_log')) {
    function aa_log(string $action, ?string $description = null, ?string $modelType = null, ?int $modelId = null): void
    {
        try {
            \App\Models\ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'description' => $description,
                'model_type' => $modelType,
                'model_id' => $modelId,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
            ]);
        } catch (\Throwable $e) {
            // Logging must never break a user flow
        }
    }
}

if (!function_exists('aa_guest_token')) {
    function aa_guest_token(): string
    {
        if (!request()->hasSession()) {
            request()->setLaravelSession(app('session.store'));
        }
        return 'guest:' . sha1(request()->session()->getId());
    }
}

if (!function_exists('aa_unique_slug')) {
    function aa_unique_slug(string $modelClass, string $source): string
    {
        $base = \Illuminate\Support\Str::slug($source) ?: 'item';
        $slug = $base;
        $i = 2;
        $query = $modelClass::query();
        if (in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($modelClass), true)) {
            $query->withTrashed();
        }
        while ((clone $query)->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}

if (!function_exists('aa_districts')) {
    function aa_districts(): array
    {
        return ['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Barishal', 'Rangpur', 'Mymensingh',
            'Cumilla', 'Gazipur', 'Narayanganj', 'Other'];
    }
}

if (!function_exists('aa_payment_methods')) {
    function aa_payment_methods(): array
    {
        return [
            'cod' => ['label' => 'Cash on Delivery', 'manual' => true, 'icon' => 'bi-truck'],
            'bkash' => ['label' => 'bKash', 'manual' => true, 'icon' => 'bi-phone'],
            'nagad' => ['label' => 'Nagad', 'manual' => true, 'icon' => 'bi-phone'],
            'bank_transfer' => ['label' => 'Bank Transfer', 'manual' => true, 'icon' => 'bi-bank'],
            'gateway' => ['label' => 'Online Payment Gateway', 'manual' => false, 'icon' => 'bi-credit-card'],
        ];
    }
}
