<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ShippingRate;
use App\Models\ShippingZone;
use App\Models\WebsiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function shipping(): View
    {
        $zones = ShippingZone::with('rates')->orderBy('id')->get();
        return view('admin.settings.shipping', compact('zones'));
    }

    public function storeZone(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'type' => 'required|in:inside_dhaka,outside_dhaka,international,custom',
            'districts' => 'nullable|string', 'estimated_days_min' => 'nullable|integer|min:0',
            'estimated_days_max' => 'nullable|integer|min:0', 'is_active' => 'sometimes|boolean',
        ]);
        $data['districts'] = array_values(array_filter(array_map('trim', explode(',', $data['districts'] ?? ''))));
        $data['estimated_days_min'] ??= 2;
        $data['estimated_days_max'] ??= 5;
        ShippingZone::create($data);
        return back()->with('success', 'Shipping zone created.');
    }

    public function updateZone(Request $request, ShippingZone $zone): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'type' => 'required|in:inside_dhaka,outside_dhaka,international,custom',
            'districts' => 'nullable|string', 'estimated_days_min' => 'nullable|integer|min:0',
            'estimated_days_max' => 'nullable|integer|min:0', 'is_active' => 'sometimes|boolean',
        ]);
        $data['districts'] = array_values(array_filter(array_map('trim', explode(',', $data['districts'] ?? ''))));
        $data['estimated_days_min'] ??= 2;
        $data['estimated_days_max'] ??= 5;
        $zone->update($data);
        return back()->with('success', 'Shipping zone updated.');
    }

    public function deleteZone(ShippingZone $zone): RedirectResponse
    {
        if ($zone->orders()->exists()) return back()->with('error', 'Zone is linked to existing orders; deactivate it instead.');
        $zone->delete();
        return back()->with('success', 'Zone removed.');
    }

    public function storeRate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_zone_id' => 'required|exists:shipping_zones,id', 'name' => 'required|string|max:120',
            'charge' => 'required|numeric|min:0', 'free_shipping_threshold' => 'nullable|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0', 'max_order_amount' => 'nullable|numeric|min:0',
            'is_active' => 'sometimes|boolean',
        ]);
        $data['min_order_amount'] ??= 0;
        ShippingRate::create($data);
        return back()->with('success', 'Shipping rate added.');
    }

    public function updateRate(Request $request, ShippingRate $rate): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120', 'charge' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0', 'min_order_amount' => 'nullable|numeric|min:0',
            'max_order_amount' => 'nullable|numeric|min:0', 'is_active' => 'sometimes|boolean',
        ]);
        $data['min_order_amount'] ??= 0;
        $rate->update($data);
        return back()->with('success', 'Shipping rate updated.');
    }

    public function deleteRate(ShippingRate $rate): RedirectResponse
    {
        $rate->delete();
        return back()->with('success', 'Shipping rate deleted.');
    }

    public function index(): View
    {
        $settings = WebsiteSetting::orderBy('group')->orderBy('label')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = $request->input('settings', []);
        foreach ($settings as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode($value) : (string) $value]);
        }
        aa_log('settings_updated', 'Store settings updated');
        return back()->with('success', 'Settings saved.');
    }

    public function activityLogs(): View
    {
        $logs = ActivityLog::with('user')->latest()->paginate(30);
        return view('admin.settings.logs', compact('logs'));
    }
}
