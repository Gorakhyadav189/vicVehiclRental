@extends('layouts.admin')

@section('title', 'Edit Maintenance')

@section('content')

<style>

    .maintenance-edit-page {
        width: 100%;
    }

    /* ==============================
       HEADER
    ============================== */

    .maintenance-edit-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .maintenance-edit-heading h1 {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
        color: #333;
    }

    .maintenance-edit-heading p {
        color: #888;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .back-maintenance-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        background: #f5f5f5;
        color: #555;

        padding: 10px 15px;
        border-radius: 7px;

        border: 1px solid #e5e5e5;

        font-size: 11px;
        font-weight: 600;

        text-decoration: none;

        transition: 0.3s;
    }

    .back-maintenance-btn:hover {
        background: #e9e9e9;
        color: #333;
    }


    /* ==============================
       MAIN CARD
    ============================== */

    .maintenance-edit-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }


    /* ==============================
       FORM
    ============================== */

    .maintenance-form-row {
        display: flex;
        flex-wrap: wrap;
        margin-left: -10px;
        margin-right: -10px;
    }

    .maintenance-form-col {
        width: 50%;
        padding-left: 10px;
        padding-right: 10px;
        margin-bottom: 20px;
    }

    .maintenance-form-col-full {
        width: 100%;
        padding-left: 10px;
        padding-right: 10px;
        margin-bottom: 20px;
    }

    .maintenance-form-group {
        width: 100%;
    }

    .maintenance-form-label {
        display: block;

        color: #555;

        font-size: 11px;
        font-weight: 600;

        margin-bottom: 7px;
    }

    .maintenance-form-label span {
        color: #e74c3c;
    }

    .maintenance-form-control {
        width: 100%;

        min-height: 40px;

        padding: 9px 11px;

        border: 1px solid #ddd;
        border-radius: 7px;

        background: #fff;

        color: #444;

        font-size: 11px;

        outline: none;

        transition: 0.3s;

        box-sizing: border-box;
    }

    .maintenance-form-control:focus {
        border-color: #f4512a;
        box-shadow: 0 0 0 2px rgba(244, 81, 42, 0.08);
    }

    textarea.maintenance-form-control {
        min-height: 110px;
        resize: vertical;
    }

    select.maintenance-form-control {
        cursor: pointer;
    }


    /* ==============================
       ERROR
    ============================== */

    .maintenance-error {
        display: block;

        margin-top: 5px;

        color: #e74c3c;

        font-size: 9px;
    }

    .maintenance-input-error {
        border-color: #e74c3c;
    }


    /* ==============================
       ALERT
    ============================== */

    .maintenance-error-box {
        background: #fff0f0;

        color: #d63031;

        border: 1px solid #ffd1d1;

        padding: 12px 15px;

        border-radius: 7px;

        font-size: 10px;

        margin-bottom: 20px;
    }

    .maintenance-error-box ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .maintenance-error-box li {
        margin-bottom: 3px;
    }


    /* ==============================
       VEHICLE INFO
    ============================== */

    .selected-vehicle {
        display: flex;
        align-items: center;
        gap: 10px;

        padding: 12px;

        margin-top: 8px;

        background: #fff8f5;

        border: 1px solid #ffe2d8;

        border-radius: 7px;
    }

    .selected-vehicle-icon {
        width: 35px;
        height: 35px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #fff0eb;
        color: #f4512a;

        border-radius: 7px;

        font-size: 13px;
    }

    .selected-vehicle-info strong {
        display: block;

        font-size: 10px;

        color: #333;
    }

    .selected-vehicle-info span {
        display: block;

        font-size: 8px;

        color: #999;

        margin-top: 3px;
    }


    /* ==============================
       BUTTONS
    ============================== */

    .maintenance-form-actions {
        display: flex;

        justify-content: flex-end;

        gap: 8px;

        padding-top: 5px;

        border-top: 1px solid #eee;

        margin-top: 5px;

        padding-top: 20px;
    }

    .maintenance-cancel-btn,
    .maintenance-update-btn {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding: 10px 16px;

        border-radius: 7px;

        font-size: 11px;

        font-weight: 600;

        text-decoration: none;

        cursor: pointer;

        transition: 0.3s;
    }

    .maintenance-cancel-btn {
        background: #f5f5f5;

        color: #555;

        border: 1px solid #e5e5e5;
    }

    .maintenance-cancel-btn:hover {
        background: #e9e9e9;

        color: #333;
    }

    .maintenance-update-btn {
        background: #f4512a;

        color: #fff;

        border: 1px solid #f4512a;
    }

    .maintenance-update-btn:hover {
        background: #d9401d;

        border-color: #d9401d;
    }


    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 700px) {

        .maintenance-edit-heading {
            align-items: flex-start;

            flex-direction: column;

            gap: 12px;
        }

        .maintenance-form-col {
            width: 100%;
        }

        .maintenance-edit-box {
            padding: 18px;
        }

        .maintenance-form-actions {
            justify-content: stretch;
            flex-direction: column;
        }

        .maintenance-cancel-btn,
        .maintenance-update-btn {
            width: 100%;
        }
    }

</style>


<div class="maintenance-edit-page">


    {{-- =========================================
         PAGE HEADER
    ========================================== --}}

    <div class="maintenance-edit-heading">

        <div>

            <h1>
                Edit Maintenance
            </h1>

            <p>
                Update vehicle maintenance and service information.
            </p>

        </div>


        <a
            href="{{ route('admin.maintenances.index') }}"
            class="back-maintenance-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Maintenance

        </a>

    </div>



    {{-- =========================================
         VALIDATION ERRORS
    ========================================== --}}

    @if($errors->any())

        <div class="maintenance-error-box">

            <strong>
                Please fix the following errors:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif



    {{-- =========================================
         EDIT FORM
    ========================================== --}}

    <div class="maintenance-edit-box">

        <form
            action="{{ route('admin.maintenances.update', $maintenance) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <div class="maintenance-form-row">


                {{-- VEHICLE --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="vehicle_id"
                            class="maintenance-form-label"
                        >

                            Vehicle <span>*</span>

                        </label>


                        <select
                            name="vehicle_id"
                            id="vehicle_id"
                            class="maintenance-form-control @error('vehicle_id') maintenance-input-error @enderror"
                            required
                        >

                            <option value="">
                                Select Vehicle
                            </option>


                            @foreach($vehicles as $vehicle)

                                <option
                                    value="{{ $vehicle->id }}"
                                    {{ old('vehicle_id', $maintenance->vehicle_id) == $vehicle->id ? 'selected' : '' }}
                                >

                                    {{ $vehicle->vehicle_name }}
                                    -
                                    {{ $vehicle->vehicle_number }}

                                </option>

                            @endforeach

                        </select>


                        @error('vehicle_id')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- TITLE --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="title"
                            class="maintenance-form-label"
                        >

                            Maintenance Title <span>*</span>

                        </label>


                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $maintenance->title) }}"
                            class="maintenance-form-control @error('title') maintenance-input-error @enderror"
                            placeholder="e.g. Engine Service"
                            required
                        >


                        @error('title')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- MAINTENANCE TYPE --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="maintenance_type"
                            class="maintenance-form-label"
                        >

                            Maintenance Type <span>*</span>

                        </label>


                        <select
                            name="maintenance_type"
                            id="maintenance_type"
                            class="maintenance-form-control @error('maintenance_type') maintenance-input-error @enderror"
                            required
                        >

                            <option value="">
                                Select Type
                            </option>

                            <option
                                value="routine"
                                {{ old('maintenance_type', $maintenance->maintenance_type) == 'routine' ? 'selected' : '' }}
                            >
                                Routine
                            </option>

                            <option
                                value="repair"
                                {{ old('maintenance_type', $maintenance->maintenance_type) == 'repair' ? 'selected' : '' }}
                            >
                                Repair
                            </option>

                            <option
                                value="service"
                                {{ old('maintenance_type', $maintenance->maintenance_type) == 'service' ? 'selected' : '' }}
                            >
                                Service
                            </option>

                            <option
                                value="inspection"
                                {{ old('maintenance_type', $maintenance->maintenance_type) == 'inspection' ? 'selected' : '' }}
                            >
                                Inspection
                            </option>

                            <option
                                value="other"
                                {{ old('maintenance_type', $maintenance->maintenance_type) == 'other' ? 'selected' : '' }}
                            >
                                Other
                            </option>

                        </select>


                        @error('maintenance_type')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- COST --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="cost"
                            class="maintenance-form-label"
                        >

                            Cost <span>*</span>

                        </label>


                        <input
                            type="number"
                            name="cost"
                            id="cost"
                            value="{{ old('cost', $maintenance->cost) }}"
                            class="maintenance-form-control @error('cost') maintenance-input-error @enderror"
                            placeholder="Enter maintenance cost"
                            min="0"
                            step="0.01"
                            required
                        >


                        @error('cost')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- START DATE --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="start_date"
                            class="maintenance-form-label"
                        >

                            Start Date <span>*</span>

                        </label>


                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            value="{{ old('start_date', $maintenance->start_date ? $maintenance->start_date->format('Y-m-d') : '') }}"
                            class="maintenance-form-control @error('start_date') maintenance-input-error @enderror"
                            required
                        >


                        @error('start_date')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- COMPLETION DATE --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="completion_date"
                            class="maintenance-form-label"
                        >

                            Completion Date

                        </label>


                        <input
                            type="date"
                            name="completion_date"
                            id="completion_date"
                            value="{{ old('completion_date', $maintenance->completion_date ? $maintenance->completion_date->format('Y-m-d') : '') }}"
                            class="maintenance-form-control @error('completion_date') maintenance-input-error @enderror"
                        >


                        @error('completion_date')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- STATUS --}}
                <div class="maintenance-form-col">

                    <div class="maintenance-form-group">

                        <label
                            for="status"
                            class="maintenance-form-label"
                        >

                            Status <span>*</span>

                        </label>


                        <select
                            name="status"
                            id="status"
                            class="maintenance-form-control @error('status') maintenance-input-error @enderror"
                            required
                        >

                            <option
                                value="pending"
                                {{ old('status', $maintenance->status) == 'pending' ? 'selected' : '' }}
                            >
                                Pending
                            </option>

                            <option
                                value="in_progress"
                                {{ old('status', $maintenance->status) == 'in_progress' ? 'selected' : '' }}
                            >
                                In Progress
                            </option>

                            <option
                                value="completed"
                                {{ old('status', $maintenance->status) == 'completed' ? 'selected' : '' }}
                            >
                                Completed
                            </option>

                        </select>


                        @error('status')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>



                {{-- DESCRIPTION --}}
                <div class="maintenance-form-col-full">

                    <div class="maintenance-form-group">

                        <label
                            for="description"
                            class="maintenance-form-label"
                        >

                            Description

                        </label>


                        <textarea
                            name="description"
                            id="description"
                            class="maintenance-form-control @error('description') maintenance-input-error @enderror"
                            placeholder="Enter maintenance description..."
                        >{{ old('description', $maintenance->description) }}</textarea>


                        @error('description')

                            <span class="maintenance-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>


            </div>



            {{-- =========================================
                 FORM ACTIONS
            ========================================== --}}

            <div class="maintenance-form-actions">

                <a
                    href="{{ route('admin.maintenances.index') }}"
                    class="maintenance-cancel-btn"
                >

                    <i class="fa-solid fa-xmark"></i>

                    Cancel

                </a>


                <button
                    type="submit"
                    class="maintenance-update-btn"
                >

                    <i class="fa-solid fa-floppy-disk"></i>

                    Update Maintenance

                </button>

            </div>


        </form>

    </div>


</div>

@endsection