@extends('layouts.admin')

@section('title', 'Create Coupon')

@section('content')
    @include('admin.coupons._form', [
        'heading' => 'Create Coupon',
        'action' => route('admin.coupons.store'),
        'method' => 'POST',
        'coupon' => null,
    ])
@endsection
