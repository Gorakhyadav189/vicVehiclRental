@extends('layouts.admin')

@section('title', 'Edit Coupon')

@section('content')
    @include('admin.coupons._form', [
        'heading' => 'Edit Coupon',
        'action' => route('admin.coupons.update', $coupon),
        'method' => 'PUT',
        'coupon' => $coupon,
    ])
@endsection
