@extends('layouts.admin')

@section('title', 'Add Maintenance')

@section('content')

<style>
    .maintenance-create-page {
        width: 100%;
    }

    .maintenance-create-heading {
        margin-bottom: 25px;
    }

    .maintenance-create-heading h1 {
        font-size: 24px;
        font-weight: 600;
        margin: 0;
    }

    .maintenance-create-heading p {
        color: #888;
        font-size: 12px;
        margin-top: 5px;
    }

    .maintenance-form-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }

    .form-section {
        margin-bottom: 25px;
    }

    .form-section:last-child {
        margin-bottom: 0;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 10px;
        font-weight: 600;
        color: #555;
        margin-bottom: 7px;
    }

    .required {
        color: #f4512a;
    }

    .form-control {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        font-size: 11px;
        color: #333;
        background: #fff;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #f4512a;
        box-shadow: 0 0 0 2px rgba(244, 81, 42, 0.08);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .error-message {
        color: #d63636;
        font-size: 9px;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .btn {
        border: none;
        border-radius: 7px;
        padding: 11px 18px;
        font-size: 10px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-cancel {
        background: #f5f5f5;
        color: #555;
    }

    .btn-cancel:hover {
        background: #eee;
        color: #333;
    }

    .btn-save {
        background: #f4512a;
        color: #fff;
    }

    .btn-save:hover {
        background: #d9411f;
        color: #fff;
    }

    .alert-success {
        background: #e9f8ef;
        color: #159957;
        border: 1px solid #ccebd8;
        padding: 12px 15px;
        border-radius: 7px;
        font-size: 11px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #ffeaea;
        color: #d63636;
        border: 1px solid #f5caca;
        padding: 12px 15px;
        border-radius: 7px;
        font-size: 11px;
        margin-bottom: 20px;
    }

    @media (max-width: 700px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full-width {
            grid-column: auto;
        }

        .form-actions {
            justify-content: stretch;
            flex-direction: column;
        }

        .btn {
            text-align: center;
        }
    }
</style>


<div class="maintenance-create-page">

    <!-- ==============================
         PAGE HEADING
    ============================== -->

    <div class="maintenance-create-heading">

        <h1>
            Add Maintenance
        </h1>

        <p>
            Create a new maintenance record for a vehicle.
        </p>

    </div>


    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

        <div class="alert-success">
            {{ session('success') }}
        </div>

    @endif


    <!-- VALIDATION ERRORS -->

    @if($errors->any())

        <div class="alert-error">

            <strong>
                Please fix the following errors:
            </strong>

            <ul style="margin:8px 0 0 15px;">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <!-- ==============================
         FORM
    ============================== -->

    <div class="maintenance-form-box">

        <form
            action="{{ route('admin.maintenances.store') }}"
            method="POST"
        >

            @csrf


            <!-- ==============================
                 VEHICLE INFORMATION
            ============================== -->

            <div class="form-section">

                <div class="form-section-title">
                    Vehicle Information
                </div>


                <div class="form-grid">

                    <!-- VEHICLE -->

                    <div class="form-group">

                        <label for="vehicle_id">
                            Vehicle <span class="required">*</span>
                        </label>

                        <select
                            name="vehicle_id"
                            id="vehicle_id"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Select Vehicle
                            </option>

                            @foreach($vehicles as $vehicle)

                                <option
                                    value="{{ $vehicle->id }}"
                                    {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                >

                                    {{ $vehicle->vehicle_name }}
                                    -
                                    {{ $vehicle->vehicle_number }}

                                </option>

                            @endforeach

                        </select>


                        @error('vehicle_id')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- MAINTENANCE TYPE -->

                    <div class="form-group">

                        <label for="maintenance_type">
                            Maintenance Type
                            <span class="required">*</span>
                        </label>

                        <select
                            name="maintenance_type"
                            id="maintenance_type"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Select Type
                            </option>

                            <option
                                value="oil_change"
                                {{ old('maintenance_type') == 'oil_change' ? 'selected' : '' }}
                            >
                                Oil Change
                            </option>

                            <option
                                value="service"
                                {{ old('maintenance_type') == 'service' ? 'selected' : '' }}
                            >
                                General Service
                            </option>

                            <option
                                value="repair"
                                {{ old('maintenance_type') == 'repair' ? 'selected' : '' }}
                            >
                                Repair
                            </option>

                            <option
                                value="tyre"
                                {{ old('maintenance_type') == 'tyre' ? 'selected' : '' }}
                            >
                                Tyre
                            </option>

                            <option
                                value="brake"
                                {{ old('maintenance_type') == 'brake' ? 'selected' : '' }}
                            >
                                Brake
                            </option>

                            <option
                                value="engine"
                                {{ old('maintenance_type') == 'engine' ? 'selected' : '' }}
                            >
                                Engine
                            </option>

                            <option
                                value="other"
                                {{ old('maintenance_type') == 'other' ? 'selected' : '' }}
                            >
                                Other
                            </option>

                        </select>


                        @error('maintenance_type')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- ==============================
                 MAINTENANCE DETAILS
            ============================== -->

            <div class="form-section">

                <div class="form-section-title">
                    Maintenance Details
                </div>


                <div class="form-grid">

                    <!-- TITLE -->

                    <div class="form-group full-width">

                        <label for="title">
                            Maintenance Title
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control"
                            value="{{ old('title') }}"
                            placeholder="Example: Full vehicle service"
                            required
                        >


                        @error('title')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- DESCRIPTION -->

                    <div class="form-group full-width">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            class="form-control"
                            placeholder="Describe the maintenance work..."
                        >{{ old('description') }}</textarea>


                        @error('description')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- ==============================
                 DATE & COST
            ============================== -->

            <div class="form-section">

                <div class="form-section-title">
                    Date & Cost
                </div>


                <div class="form-grid">

                    <!-- START DATE -->

                    <div class="form-group">

                        <label for="start_date">
                            Start Date
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            class="form-control"
                            value="{{ old('start_date', date('Y-m-d')) }}"
                            required
                        >


                        @error('start_date')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- COMPLETION DATE -->

                    <div class="form-group">

                        <label for="completion_date">
                            Completion Date
                        </label>

                        <input
                            type="date"
                            name="completion_date"
                            id="completion_date"
                            class="form-control"
                            value="{{ old('completion_date') }}"
                        >


                        @error('completion_date')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- COST -->

                    <div class="form-group">

                        <label for="cost">
                            Maintenance Cost
                            <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            name="cost"
                            id="cost"
                            class="form-control"
                            value="{{ old('cost', 0) }}"
                            min="0"
                            step="0.01"
                            placeholder="0.00"
                            required
                        >


                        @error('cost')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label for="status">
                            Status
                            <span class="required">*</span>
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-control"
                            required
                        >

                            <option
                                value="pending"
                                {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}
                            >
                                Pending
                            </option>

                            <option
                                value="in_progress"
                                {{ old('status') == 'in_progress' ? 'selected' : '' }}
                            >
                                In Progress
                            </option>

                            <option
                                value="completed"
                                {{ old('status') == 'completed' ? 'selected' : '' }}
                            >
                                Completed
                            </option>

                        </select>


                        @error('status')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- ==============================
                 NOTES
            ============================== -->

            <div class="form-section">

                <div class="form-section-title">
                    Additional Notes
                </div>


                <div class="form-group">

                    <label for="notes">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        class="form-control"
                        placeholder="Add any additional notes..."
                    >{{ old('notes') }}</textarea>


                    @error('notes')

                        <div class="error-message">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

            </div>


            <!-- ==============================
                 ACTIONS
            ============================== -->

            <div class="form-actions">

                <a
                    href="{{ route('admin.maintenances.index') }}"
                    class="btn btn-cancel"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="btn btn-save"
                >
                    <i class="fa-solid fa-check"></i>
                    Save Maintenance
                </button>

            </div>

        </form>

    </div>

</div>

@endsection