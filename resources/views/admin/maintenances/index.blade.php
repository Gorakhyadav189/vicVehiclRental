@extends('layouts.admin')

@section('title', 'Maintenance')

@section('content')

<style>

    .maintenance-page {
        width: 100%;
    }

    /* ==============================
       HEADER
    ============================== */

    .maintenance-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .maintenance-heading h1 {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    .maintenance-heading p {
        color: #888;
        font-size: 12px;
        margin-top: 5px;
    }

    .add-maintenance-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        background: #f4512a;
        color: #fff;

        padding: 10px 15px;
        border-radius: 7px;

        font-size: 11px;
        font-weight: 600;

        text-decoration: none;

        transition: 0.3s;
    }

    .add-maintenance-btn:hover {
        background: #d9401d;
        color: #fff;
    }


    /* ==============================
       SUCCESS MESSAGE
    ============================== */

    .success-message {
        background: #e9f8ef;
        color: #159957;

        border: 1px solid #ccebd8;

        padding: 12px 15px;
        border-radius: 7px;

        font-size: 11px;

        margin-bottom: 20px;
    }


    /* ==============================
       ERROR MESSAGE
    ============================== */

    .error-message {
        background: #ffeaea;
        color: #d63636;

        border: 1px solid #f5cccc;

        padding: 12px 15px;
        border-radius: 7px;

        font-size: 11px;

        margin-bottom: 20px;
    }


    /* ==============================
       CARD
    ============================== */

    .maintenance-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
    }


    /* ==============================
       TABLE
    ============================== */

    .maintenance-table-wrapper {
        overflow-x: auto;
    }

    .maintenance-table {
        width: 100%;
        border-collapse: collapse;
    }

    .maintenance-table th {
        text-align: left;

        color: #999;

        font-size: 9px;
        font-weight: 500;

        padding: 11px 10px;

        border-bottom: 1px solid #eee;

        white-space: nowrap;
    }

    .maintenance-table td {
        padding: 13px 10px;

        border-bottom: 1px solid #f1f1f1;

        font-size: 10px;

        white-space: nowrap;

        color: #444;
    }

    .maintenance-table tbody tr:last-child td {
        border-bottom: none;
    }

    .maintenance-table tbody tr:hover {
        background: #fafafa;
    }


    /* ==============================
       VEHICLE
    ============================== */

    .vehicle-info {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .vehicle-icon {
        width: 32px;
        height: 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 7px;

        background: #fff0eb;
        color: #f4512a;

        font-size: 13px;
    }

    .vehicle-details strong {
        display: block;

        color: #333;

        font-size: 10px;
        font-weight: 600;
    }

    .vehicle-details span {
        display: block;

        color: #999;

        font-size: 8px;

        margin-top: 3px;
    }


    /* ==============================
       MAINTENANCE
    ============================== */

    .maintenance-title {
        font-weight: 600;
        color: #333;
    }

    .maintenance-description {
        color: #999;

        font-size: 8px;

        max-width: 220px;

        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;
    }


    /* ==============================
       TYPE
    ============================== */

    .maintenance-type {
        display: inline-block;

        background: #f5f5f5;

        color: #666;

        padding: 5px 8px;

        border-radius: 5px;

        font-size: 8px;
    }


    /* ==============================
       COST
    ============================== */

    .maintenance-cost {
        font-weight: 600;
        color: #333;
    }


    /* ==============================
       STATUS
    ============================== */

    .maintenance-status {
        display: inline-block;

        padding: 5px 9px;

        border-radius: 20px;

        font-size: 8px;

        font-weight: 600;
    }

    .status-pending {
        background: #fff5dc;
        color: #d68b00;
    }

    .status-in-progress {
        background: #e8f2ff;
        color: #2878d4;
    }

    .status-completed {
        background: #e9f8ef;
        color: #159957;
    }


    /* ==============================
       ACTIONS
    ============================== */

    .maintenance-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-btn {
        width: 28px;
        height: 28px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 6px;

        border: 1px solid #eee;

        background: #fff;

        color: #666;

        font-size: 10px;

        text-decoration: none;

        cursor: pointer;

        transition: 0.3s;
    }

    .action-btn:hover {
        border-color: #f4512a;
        color: #f4512a;
    }

    .delete-btn:hover {
        border-color: #e74c3c;
        color: #e74c3c;
    }

    .delete-form {
        display: inline;
    }


    /* ==============================
       EMPTY STATE
    ============================== */

    .empty-maintenance {
        text-align: center;

        padding: 60px 20px;

        color: #999;
    }

    .empty-maintenance i {
        display: block;

        font-size: 38px;

        color: #ddd;

        margin-bottom: 15px;
    }

    .empty-maintenance h3 {
        font-size: 14px;

        color: #555;

        margin: 0 0 6px;
    }

    .empty-maintenance p {
        font-size: 10px;

        margin: 0 0 18px;
    }


    /* ==============================
       PAGINATION
    ============================== */

    .maintenance-pagination {
        margin-top: 20px;
    }


    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 700px) {

        .maintenance-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }

    }

</style>


<div class="maintenance-page">


    {{-- =========================================
         HEADER
    ========================================== --}}

    <div class="maintenance-heading">

        <div>

            <h1>
                Maintenance
            </h1>

            <p>
                Manage vehicle maintenance and service records.
            </p>

        </div>


        <a
            href="{{ route('admin.maintenances.create') }}"
            class="add-maintenance-btn"
        >

            <i class="fa-solid fa-plus"></i>

            Add Maintenance

        </a>

    </div>



    {{-- =========================================
         SUCCESS MESSAGE
    ========================================== --}}

    @if(session('success'))

        <div class="success-message">

            <i class="fa-solid fa-circle-check"></i>

            {{ session('success') }}

        </div>

    @endif



    {{-- =========================================
         ERROR MESSAGE
    ========================================== --}}

    @if(session('error'))

        <div class="error-message">

            <i class="fa-solid fa-circle-exclamation"></i>

            {{ session('error') }}

        </div>

    @endif



    {{-- =========================================
         VALIDATION ERRORS
    ========================================== --}}

    @if($errors->any())

        <div class="error-message">

            <strong>
                Please fix the following errors:
            </strong>

            <ul style="margin: 8px 0 0 15px;">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif



    {{-- =========================================
         MAINTENANCE TABLE
    ========================================== --}}

    <div class="maintenance-box">


        @if($maintenances->count() > 0)


            <div class="maintenance-table-wrapper">

                <table class="maintenance-table">

                    <thead>

                        <tr>

                            <th>
                                VEHICLE
                            </th>

                            <th>
                                MAINTENANCE
                            </th>

                            <th>
                                TYPE
                            </th>

                            <th>
                                COST
                            </th>

                            <th>
                                START DATE
                            </th>

                            <th>
                                COMPLETION DATE
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTION
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($maintenances as $maintenance)

                            <tr>


                                {{-- =================================
                                     VEHICLE
                                ================================== --}}

                                <td>

                                    <div class="vehicle-info">

                                        <div class="vehicle-icon">

                                            <i class="fa-solid fa-car"></i>

                                        </div>


                                        <div class="vehicle-details">

                                            <strong>

                                                {{ $maintenance->vehicle?->vehicle_name ?? 'N/A' }}

                                            </strong>

                                            <span>

                                                {{ $maintenance->vehicle?->vehicle_number ?? 'N/A' }}

                                            </span>

                                        </div>

                                    </div>

                                </td>



                                {{-- =================================
                                     TITLE
                                ================================== --}}

                                <td>

                                    <div class="maintenance-title">

                                        {{ $maintenance->title }}

                                    </div>


                                    @if($maintenance->description)

                                        <div class="maintenance-description">

                                            {{ $maintenance->description }}

                                        </div>

                                    @endif

                                </td>



                                {{-- =================================
                                     TYPE
                                ================================== --}}

                                <td>

                                    <span class="maintenance-type">

                                        {{ $maintenance->maintenance_type }}

                                    </span>

                                </td>



                                {{-- =================================
                                     COST
                                ================================== --}}

                                <td>

                                    <span class="maintenance-cost">

                                        ₹{{ number_format((float) $maintenance->cost, 2) }}

                                    </span>

                                </td>



                                {{-- =================================
                                     START DATE
                                ================================== --}}

                                <td>

                                    @if($maintenance->start_date)

                                        {{ $maintenance->start_date->format('d M Y') }}

                                    @else

                                        N/A

                                    @endif

                                </td>



                                {{-- =================================
                                     COMPLETION DATE
                                ================================== --}}

                                <td>

                                    @if($maintenance->completion_date)

                                        {{ $maintenance->completion_date->format('d M Y') }}

                                    @else

                                        N/A

                                    @endif

                                </td>



                                {{-- =================================
                                     STATUS
                                ================================== --}}

                                <td>

                                    @switch($maintenance->status)

                                        @case('pending')

                                            <span class="maintenance-status status-pending">

                                                Pending

                                            </span>

                                            @break


                                        @case('in_progress')

                                            <span class="maintenance-status status-in-progress">

                                                In Progress

                                            </span>

                                            @break


                                        @case('completed')

                                            <span class="maintenance-status status-completed">

                                                Completed

                                            </span>

                                            @break


                                        @default

                                            <span class="maintenance-status">

                                                {{ ucfirst($maintenance->status) }}

                                            </span>

                                    @endswitch

                                </td>



                                {{-- =================================
                                     ACTIONS
                                ================================== --}}

                                <td>

                                    <div class="maintenance-actions">


                                        {{-- VIEW --}}

                                        <a
                                            href="{{ route('admin.maintenances.show', $maintenance) }}"
                                            class="action-btn"
                                            title="View Maintenance"
                                        >

                                            <i class="fa-solid fa-eye"></i>

                                        </a>



                                        {{-- EDIT --}}

                                        <a
                                            href="{{ route('admin.maintenances.edit', $maintenance) }}"
                                            class="action-btn"
                                            title="Edit Maintenance"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                        </a>



                                        {{-- DELETE --}}

                                        <form
                                            action="{{ route('admin.maintenances.destroy', $maintenance) }}"
                                            method="POST"
                                            class="delete-form"
                                            onsubmit="return confirm('Are you sure you want to delete this maintenance record?');"
                                        >

                                            @csrf

                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="action-btn delete-btn"
                                                title="Delete Maintenance"
                                            >

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>


                                    </div>

                                </td>


                            </tr>

                        @endforeach


                    </tbody>

                </table>

            </div>



            {{-- =========================================
                 PAGINATION
            ========================================== --}}

            @if($maintenances->hasPages())

                <div class="maintenance-pagination">

                    {{ $maintenances->links() }}

                </div>

            @endif


        @else


            {{-- =========================================
                 EMPTY STATE
            ========================================== --}}

            <div class="empty-maintenance">

                <i class="fa-solid fa-screwdriver-wrench"></i>

                <h3>
                    No Maintenance Records
                </h3>

                <p>
                    No maintenance records have been added yet.
                </p>


                <a
                    href="{{ route('admin.maintenances.create') }}"
                    class="add-maintenance-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add Maintenance

                </a>

            </div>

        @endif


    </div>


</div>

@endsection