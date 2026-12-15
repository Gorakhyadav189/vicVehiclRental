<style>
    .coupon-form-page { max-width:850px; }
    .form-card { background:#fff; border:1px solid #eee; border-radius:10px; padding:24px; }
    .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
    .field label { display:block; margin-bottom:7px; color:#555; font-size:11px; }
    .field input, .field select { width:100%; padding:11px 12px; border:1px solid #ddd; border-radius:6px; font:inherit; font-size:12px; }
    .field small { display:block; color:#888; font-size:10px; margin-top:5px; }
    .checkbox-field { display:flex; align-items:center; gap:8px; margin-top:20px; font-size:11px; }
    .form-actions { display:flex; gap:10px; justify-content:flex-end; margin-top:24px; }
    .btn { border:0; border-radius:6px; padding:11px 17px; font-size:11px; cursor:pointer; text-decoration:none; }
    .btn-primary { background:#f4512a; color:#fff; }
    .btn-secondary { background:#f3f3f3; color:#444; }
    .errors { margin-bottom:18px; padding:12px 16px; border-radius:7px; background:#fff0f0; color:#bd2828; font-size:11px; }
    @media(max-width:650px) { .form-grid { grid-template-columns:1fr; } }
</style>

<div class="coupon-form-page">
    <h1 style="font-size:24px;margin:0 0 20px;">{{ $heading }}</h1>
    @if($errors->any())
        <div class="errors">
            <strong>Please correct the following:</strong>
            <ul style="padding-left:18px;margin-top:8px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" action="{{ $action }}" method="POST">
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif

        <div class="form-grid">
            <div class="field">
                <label for="code">Coupon Code</label>
                <input id="code" name="code" value="{{ old('code', $coupon->code ?? '') }}" maxlength="50" required>
                <small>Letters, numbers, dashes, and underscores. Saved in uppercase.</small>
            </div>
            <div class="field">
                <label for="type">Discount Type</label>
                <select id="type" name="type" required>
                    <option value="percent" @selected(old('type', $coupon->type ?? 'percent') === 'percent')>Percentage</option>
                    <option value="fixed" @selected(old('type', $coupon->type ?? '') === 'fixed')>Fixed amount</option>
                </select>
            </div>
            <div class="field">
                <label for="value">Discount Value</label>
                <input id="value" name="value" type="number" min="0.01" step="0.01" value="{{ old('value', $coupon->value ?? '') }}" required>
                <small>Percentage values must be 100 or less.</small>
            </div>
            <div class="field">
                <label for="min_amount">Minimum Booking Amount (₹)</label>
                <input id="min_amount" name="min_amount" type="number" min="0" step="0.01" value="{{ old('min_amount', $coupon->min_amount ?? 0) }}">
            </div>
            <div class="field">
                <label for="max_discount">Maximum Discount (₹)</label>
                <input id="max_discount" name="max_discount" type="number" min="0.01" step="0.01" value="{{ old('max_discount', $coupon->max_discount ?? '') }}">
                <small>Optional cap applied to the calculated discount.</small>
            </div>
            <div class="field">
                <label for="usage_limit">Usage Limit</label>
                <input id="usage_limit" name="usage_limit" type="number" min="1" step="1" value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}">
                <small>Leave blank for unlimited uses.</small>
            </div>
            <div class="field">
                <label for="starts_at">Starts At</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $coupon?->starts_at?->format('Y-m-d\TH:i')) }}">
            </div>
            <div class="field">
                <label for="expires_at">Expires At</label>
                <input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at', $coupon?->expires_at?->format('Y-m-d\TH:i')) }}">
            </div>
        </div>

        <label class="checkbox-field">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true))>
            Coupon is active
        </label>

        <div class="form-actions">
            <a class="btn btn-secondary" href="{{ route('admin.coupons.index') }}">Cancel</a>
            <button class="btn btn-primary" type="submit">{{ $method === 'POST' ? 'Create Coupon' : 'Save Changes' }}</button>
        </div>
    </form>
</div>
