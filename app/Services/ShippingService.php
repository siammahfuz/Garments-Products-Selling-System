<?php

namespace App\Services;

use App\Models\ShippingRate;
use App\Models\ShippingZone;

class ShippingService
{
    public function zones()
    {
        return ShippingZone::with('rates')->where('is_active', true)->orderBy('id')->get();
    }

    public function detectZone(?string $district, ?string $city = null): ?ShippingZone
    {
        $needle = mb_strtolower(trim((string) ($district ?: $city)));
        $zones = $this->zones();

        foreach ($zones as $zone) {
            $districts = array_map('mb_strtolower', array_map('trim', $zone->districts ?? []));
            if ($needle !== '' && in_array($needle, $districts, true)) return $zone;
            if ($zone->type === 'inside_dhaka' && in_array($needle, ['dhaka', 'dhaka division', 'dhaka metro', 'gazipur', 'narayanganj', 'manikganj'], true)) return $zone;
        }
        foreach ($zones as $zone) {
            if ($zone->type === 'outside_dhaka') return $zone;
        }
        return $zones->first();
    }

    public function calculate(float $subtotal, ?string $district = null, ?string $city = null, bool $freeShippingCoupon = false): array
    {
        $zone = $this->detectZone($district, $city);
        $rate = $zone ? $zone->rates()->where('is_active', true)
            ->where('min_order_amount', '<=', $subtotal)
            ->where(function ($q) use ($subtotal) { $q->whereNull('max_order_amount')->orWhere('max_order_amount', '>=', $subtotal); })
            ->orderBy('charge')->first() : null;

        $rate ??= ShippingRate::where('is_active', true)->orderBy('charge')->first();

        $charge = (float) ($rate->charge ?? 0);
        $globalFree = (float) aa_setting('free_shipping_threshold', 0);
        $threshold = $rate && $rate->free_shipping_threshold !== null
            ? (float) $rate->free_shipping_threshold : $globalFree;

        $isFree = $freeShippingCoupon || ($threshold > 0 && $subtotal >= $threshold);
        if ($isFree) $charge = 0;

        return [
            'zone' => $zone,
            'rate' => $rate,
            'charge' => $charge,
            'is_free' => $isFree,
            'free_shipping_threshold' => $threshold,
            'estimated_days' => $zone ? ($zone->estimated_days_min . '-' . $zone->estimated_days_max . ' days') : '3-5 days',
        ];
    }
}
