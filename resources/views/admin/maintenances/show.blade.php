@extends('layouts.admin')

@section('title', 'Maintenance Details')

@section('content')

<style>
    .maintenance-page {
        padding: 10px 0 30px;
    }

    .maintenance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .maintenance-title {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
    }

    .maintenance-subtitle {
        margin: 5px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    .maintenance-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .maintenance-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .maintenance-btn-back {
        background: #6b7280;
        color: #fff;
    }

    .maintenance-btn-back:hover {
        background: #4b5563;
        color: #fff;
    }

    .maintenance-btn-edit {
        background: #2563eb;
        color: #fff;
    }

    .maintenance-btn-edit:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .maintenance-card {
        height: 100%;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .maintenance-card-header {
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .maintenance-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 600;
        color: #1f2937;
    }

    .maintenance-card-body {
        padding: 20px;
    }

    .maintenance-info {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .maintenance-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .maintenance-info-row:first-child {
        padding-top: 0;
    }

    .maintenance-info-row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .maintenance-label {
        min-width: 160px;
        color: #6b7280;
        font-size: 14px;
        font-weight: 500;
    }

    .maintenance-value {
        color: #111827;
        font-size: 14px;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }

    .maintenance-description {
        line-height: 1.6;
        font-weight: 400;
        max-width: 65%;
    }

    .maintenance-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .maintenance-badge-success {
        background: #dcfce7;
        color: #166534;
    }

    .maintenance-badge-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .maintenance-badge-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .maintenance-cost {
        color: #059669;
        font-size: 16px;
        font-weight: 700;
    }

    .maintenance-empty {
        color: #9ca3af;
        font-weight: 400;
    }

    .maintenance-vehicle-name {
        color: #2563eb;
        font-weight: 700;
    }

    @media (max-width: 767px) {

        .maintenance-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .maintenance-actions {
            width: 100%;
        }

        .maintenance-btn {
            justify-content: center;
        }

        .maintenance-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .maintenance-label {
            min-width: auto;
        }

        .maintenance-value {
            text-align: left;
        }

        .maintenance-description {
            max-width: 100%;
        }
    }
</style>


<div class="container-fluid maintenance-page">

    {{-- Page Header --}}
    <div class="maintenance-header">

        <div>
            <h1 class="maintenance-title">
                Maintenance Details
            </h1>

            <p class="maintenance-subtitle">
                View maintenance record information
            </p>
        </div>

        <div class="maintenance-actions">

            <a href="{{ route('admin.maintenances.index') }}"
               class="maintenance-btn maintenance-btn-back">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('admin.maintenances.edit', $maintenance->id) }}"
               class="maintenance-btn maintenance-btn-edit">
                <i class="fas fa-edit"></i>
                Edit
            </a>

        </div>

    </div>


    <div class="row">

        {{-- Vehicle Information --}}
        <div class="col-lg-6 col-md-12 mb-4">

            <div class="maintenance-card">

                <div class="maintenance-card-header">
                    <h5 class="maintenance-card-title">
                        <i class="fas fa-car me-2"></i>
                        Vehicle Information
                    </h5>
                </div>

                <div class="maintenance-card-body">

                    <div class="maintenance-info">

                        {{-- Vehicle --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Vehicle
                            </span>

                            <span class="maintenance-value">

                                @if($maintenance->vehicle)

                                    <span class="maintenance-vehicle-name">
                                        {{ $maintenance->vehicle->make ?? '' }}
                                        {{ $maintenance->vehicle->model ?? '' }}
                                    </span>

                                @else

                                    <span class="maintenance-empty">
                                        N/A
                                    </span>

                                @endif

                            </span>

                        </div>


                        {{-- Registration Number --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Registration Number
                            </span>

                            <span class="maintenance-value">

                                @if($maintenance->vehicle)

                                    {{ $maintenance->vehicle->registration_number ?? 'N/A' }}

                                @else

                                    <span class="maintenance-empty">
                                        N/A
                                    </span>

                                @endif

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Maintenance Information --}}
        <div class="col-lg-6 col-md-12 mb-4">

            <div class="maintenance-card">

                <div class="maintenance-card-header">
                    <h5 class="maintenance-card-title">
                        <i class="fas fa-tools me-2"></i>
                        Maintenance Information
                    </h5>
                </div>

                <div class="maintenance-card-body">

                    <div class="maintenance-info">

                        {{-- Maintenance Type --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Maintenance Type
                            </span>

                            <span class="maintenance-value">
                                {{ $maintenance->maintenance_type ?? 'N/A' }}
                            </span>

                        </div>


                        {{-- Description --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Description
                            </span>

                            <span class="maintenance-value maintenance-description">
                                {{ $maintenance->description ?? 'N/A' }}
                            </span>

                        </div>


                        {{-- Status --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Status
                            </span>

                            <span class="maintenance-value">

                                @php
                                    $status = $maintenance->status ?? null;
                                @endphp

                                @if($status === 'completed')

                                    <span class="maintenance-badge maintenance-badge-success">
                                        Completed
                                    </span>

                                @elseif($status === 'in_progress')

                                    <span class="maintenance-badge maintenance-badge-warning">
                                        In Progress
                                    </span>

                                @elseif($status === 'pending')

                                    <span class="maintenance-badge maintenance-badge-secondary">
                                        Pending
                                    </span>

                                @else

                                    <span class="maintenance-badge maintenance-badge-secondary">
                                        {{ $status ? ucfirst(str_replace('_', ' ', $status)) : 'N/A' }}
                                    </span>

                                @endif

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Cost & Date --}}
        <div class="col-lg-6 col-md-12 mb-4">

            <div class="maintenance-card">

                <div class="maintenance-card-header">
                    <h5 class="maintenance-card-title">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Cost & Date
                    </h5>
                </div>

                <div class="maintenance-card-body">

                    <div class="maintenance-info">

                        {{-- Maintenance Date --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Maintenance Date
                            </span>

                            <span class="maintenance-value">

                                @if($maintenance->maintenance_date)

                                    {{ \Carbon\Carbon::parse($maintenance->maintenance_date)->format('d M Y') }}

                                @else

                                    <span class="maintenance-empty">
                                        N/A
                                    </span>

                                @endif

                            </span>

                        </div>


                        {{-- Next Maintenance Date --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Next Maintenance Date
                            </span>

                            <span class="maintenance-value">

                                @if($maintenance->next_maintenance_date)

                                    {{ \Carbon\Carbon::parse($maintenance->next_maintenance_date)->format('d M Y') }}

                                @else

                                    <span class="maintenance-empty">
                                        N/A
                                    </span>

                                @endif

                            </span>

                        </div>


                        {{-- Cost --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Cost
                            </span>

                            <span class="maintenance-value maintenance-cost">

                                ₹{{ number_format((float) ($maintenance->cost ?? 0), 2) }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Additional Information --}}
        <div class="col-lg-6 col-md-12 mb-4">

            <div class="maintenance-card">

                <div class="maintenance-card-header">
                    <h5 class="maintenance-card-title">
                        <i class="fas fa-info-circle me-2"></i>
                        Additional Information
                    </h5>
                </div>

                <div class="maintenance-card-body">

                    <div class="maintenance-info">

                        {{-- Created At --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Created At
                            </span>

                            <span class="maintenance-value">

                                @if($maintenance->created_at)

                                    {{ $maintenance->created_at->format('d M Y, h:i A') }}

                                @else

                                    <span class="maintenance-empty">
                                        N/A
                                    </span>

                                @endif

                            </span>

                        </div>


                        {{-- Last Updated --}}
                        <div class="maintenance-info-row">

                            <span class="maintenance-label">
                                Last Updated
                            </span>

                            <span class="maintenance-value">

                                @if($maintenance->updated_at)

                                    {{ $maintenance->updated_at->format('d M Y, h:i A') }}

                                @else

                                    <span class="maintenance-empty">
                                        N/A
                                    </span>

                                @endif

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection