@php($a = $address ?? null)
<div class="col-md-6"><label class="form-label">Label</label><input name="label" required value="{{ old('label', $a?->label) }}" class="form-control" placeholder="Home / Office"></div>
<div class="col-md-6"><label class="form-label">Full Name</label><input name="full_name" required value="{{ old('full_name', $a?->full_name ?? auth()->user()->name) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Address Line 1</label><input name="address_line_1" required value="{{ old('address_line_1', $a?->address_line_1) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Address Line 2 (optional)</label><input name="address_line_2" value="{{ old('address_line_2', $a?->address_line_2) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">City</label><input name="city" required value="{{ old('city', $a?->city) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">District</label>
    <select name="district" required class="form-select">
        <option value="">Select district</option>
        @foreach(aa_districts() as $district)
            <option value="{{ $district }}" {{ old('district', $a?->district) === $district ? 'selected' : '' }}>{{ $district }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-6"><label class="form-label">Postal Code</label><input name="postal_code" value="{{ old('postal_code', $a?->postal_code) }}" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Phone</label><input name="phone" required value="{{ old('phone', $a?->phone ?? auth()->user()->phone) }}" class="form-control"></div>
<div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_default_shipping" value="1" {{ old('is_default_shipping', $a?->is_default_shipping) ? 'checked' : '' }}><label class="form-check-label small">Default shipping address</label></div></div>
<div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_default_billing" value="1" {{ old('is_default_billing', $a?->is_default_billing) ? 'checked' : '' }}><label class="form-check-label small">Default billing address</label></div></div>
