@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')
<style>
    .coupon-page { max-width: 1200px; }
    .page-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:22px; }
    .page-header h1 { margin:0; font-size:24px; }
    .page-header p { margin:5px 0 0; color:#888; font-size:12px; }
    .card { background:#fff; border:1px solid #eee; border-radius:10px; padding:22px; }
    .add-btn, .action-btn { display:inline-flex; align-items:center; gap:7px; border-radius:6px; text-decoration:none; }
    .add-btn { padding:11px 16px; background:#f4512a; color:#fff; font-size:11px; }
    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:13px 10px; border-bottom:1px solid #eee; text-align:left; font-size:11px; white-space:nowrap; }
    th { color:#777; font-size:10px; font-weight:500; }
    .code { color:#f4512a; font-weight:600; }
    .status { padding:5px 9px; border-radius:15px; font-size:9px; }
    .active { background:#e8f8ef; color:#159447; }
    .inactive { background:#f4f4f4; color:#888; }
    .actions { display:flex; gap:7px; }
    .action-btn { justify-content:center; width:31px; height:31px; border:1px solid #eee; color:#555; background:white; }
    .delete-btn { color:#d93636; cursor:pointer; }
    .message { padding:12px 16px; margin-bottom:18px; border-radius:7px; background:#eafaf0; color:#159447; font-size:11px; }
</style>

<div class="coupon-page">
    <div class="page-header">
        <div>
            <h1>Coupons</h1>
            <p>Create and manage promotional codes.</p>
        </div>
        <a class="add-btn" href="{{ route('admin.coupons.create') }}">
            <i class="fa-solid fa-plus"></i> Add Coupon
        </a>
    </div>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>CODE</th>
                        <th>DISCOUNT</th>
                        <th>MINIMUM</th>
                        <th>USAGE</th>
                        <th>VALIDITY</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td class="code">{{ $coupon->code }}</td>
                            <td>{{ $coupon->type === 'percent' ? number_format($coupon->value, 2) . '%' : '₹' . number_format($coupon->value, 2) }}</td>
                            <td>₹{{ number_format($coupon->min_amount, 2) }}</td>
                            <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? 'Unlimited' }}</td>
                            <td>
                                {{ $coupon->starts_at?->format('d M Y') ?? 'Any time' }}
                                to
                                {{ $coupon->expires_at?->format('d M Y') ?? 'No expiry' }}
                            </td>
                            <td>
                                <span class="status {{ $coupon->is_active ? 'active' : 'inactive' }}">
                                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="action-btn" href="{{ route('admin.coupons.edit', $coupon) }}" aria-label="Edit coupon">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Delete this coupon?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn delete-btn" type="submit" aria-label="Delete coupon">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:#888;padding:35px;">No coupons have been created.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:18px;">{{ $coupons->links() }}</div>
    </div>
</div>
@endsection
