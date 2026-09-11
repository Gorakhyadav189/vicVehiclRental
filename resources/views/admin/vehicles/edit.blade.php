@extends('layouts.admin')

@section('title', 'Edit Vehicle')

@section('content')

<style>

    .vehicle-form-page {
        max-width: 1000px;
    }

    .form-heading {
        margin-bottom: 25px;
    }

    .form-heading h1 {
        font-size: 24px;
        margin: 0;
    }

    .form-heading p {
        color: #888;
        font-size: 12px;
        margin-top: 5px;
    }

    .vehicle-form-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }

    .form-section {
        margin-bottom: 25px;
    }

    .form-section h3 {
        font-size: 14px;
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

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 10px;
        font-weight: 500;
        margin-bottom: 7px;
        color: #555;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        padding: 10px 12px;
        font-family: inherit;
        font-size: 10px;
        outline: none;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #f4512a;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .error {
        color: #e74c3c;
        font-size: 9px;
        margin-top: 5px;
    }

    .current-image {
        margin-top: 10px;
    }

    .current-image img {
        width: 180px;
        height: 110px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .no-image {
        width: 180px;
        height: 110px;
        background: #fff5f1;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f4512a;
        font-size: 30px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .cancel-btn {
        padding: 10px 18px;
        border: 1px solid #ddd;
        border-radius: 6px;
        color: #666;
        font-size: 10px;
        text-decoration: none;
    }

    .save-btn {
        border: none;
        background: #f4512a;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 10px;
        cursor: pointer;
    }

    .save-btn:hover {
        background: #d93f1d;
    }

    @media(max-width: 700px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

    }

</style>


<div class="vehicle-form-page">


    <!-- PAGE HEADER -->

    <div class="form-heading">

        <h1>
            Edit Vehicle
        </h1>

        <p>
            Update information for {{ $vehicle->vehicle_name }}.
        </p>

    </div>


    <!-- FORM CARD -->

    <div class="vehicle-form-card">

        <form
            action="{{ route('admin.vehicles.update', $vehicle->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @method('PUT')


            <!-- BASIC INFORMATION -->

            <div class="form-section">

                <h3>
                    Basic Information
                </h3>


                <div class="form-grid">


                    <!-- VEHICLE NAME -->

                    <div class="form-group">

                        <label>
                            Vehicle Name *
                        </label>

                        <input
                            type="text"
                            name="vehicle_name"
                            value="{{ old('vehicle_name', $vehicle->vehicle_name) }}"
                            placeholder="BMW X5"
                        >

                        @error('vehicle_name')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- BRAND -->

                    <div class="form-group">

                        <label>
                            Brand *
                        </label>

                        <input
                            type="text"
                            name="brand"
                            value="{{ old('brand', $vehicle->brand) }}"
                            placeholder="BMW"
                        >

                        @error('brand')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- MODEL -->

                    <div class="form-group">

                        <label>
                            Model *
                        </label>

                        <input
                            type="text"
                            name="model"
                            value="{{ old('model', $vehicle->model) }}"
                            placeholder="X5 2025"
                        >

                        @error('model')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- VEHICLE NUMBER -->

                    <div class="form-group">

                        <label>
                            Vehicle Number *
                        </label>

                        <input
                            type="text"
                            name="vehicle_number"
                            value="{{ old('vehicle_number', $vehicle->vehicle_number) }}"
                            placeholder="PB10AB1234"
                        >

                        @error('vehicle_number')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- VEHICLE TYPE -->

                    <div class="form-group">

                        <label>
                            Vehicle Type *
                        </label>

                        <select name="vehicle_type">

                            <option value="">
                                Select Type
                            </option>

                            <option
                                value="car"
                                {{ old('vehicle_type', $vehicle->vehicle_type) == 'car' ? 'selected' : '' }}
                            >
                                Car
                            </option>

                            <option
                                value="bike"
                                {{ old('vehicle_type', $vehicle->vehicle_type) == 'bike' ? 'selected' : '' }}
                            >
                                Bike
                            </option>

                        </select>

                        @error('vehicle_type')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- SEATS -->

                    <div class="form-group">

                        <label>
                            Seats
                        </label>

                        <input
                            type="number"
                            name="seats"
                            value="{{ old('seats', $vehicle->seats) }}"
                            placeholder="5"
                            min="1"
                        >

                        @error('seats')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                </div>

            </div>



            <!-- SPECIFICATIONS -->

            <div class="form-section">

                <h3>
                    Vehicle Specifications
                </h3>


                <div class="form-grid">


                    <!-- FUEL -->

                    <div class="form-group">

                        <label>
                            Fuel Type *
                        </label>

                        <select name="fuel_type">

                            <option value="">
                                Select Fuel
                            </option>

                            <option
                                value="petrol"
                                {{ old('fuel_type', $vehicle->fuel_type) == 'petrol' ? 'selected' : '' }}
                            >
                                Petrol
                            </option>

                            <option
                                value="diesel"
                                {{ old('fuel_type', $vehicle->fuel_type) == 'diesel' ? 'selected' : '' }}
                            >
                                Diesel
                            </option>

                            <option
                                value="electric"
                                {{ old('fuel_type', $vehicle->fuel_type) == 'electric' ? 'selected' : '' }}
                            >
                                Electric
                            </option>

                            <option
                                value="cng"
                                {{ old('fuel_type', $vehicle->fuel_type) == 'cng' ? 'selected' : '' }}
                            >
                                CNG
                            </option>

                        </select>

                        @error('fuel_type')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- TRANSMISSION -->

                    <div class="form-group">

                        <label>
                            Transmission
                        </label>

                        <select name="transmission">

                            <option value="">
                                Select Transmission
                            </option>

                            <option
                                value="manual"
                                {{ old('transmission', $vehicle->transmission) == 'manual' ? 'selected' : '' }}
                            >
                                Manual
                            </option>

                            <option
                                value="automatic"
                                {{ old('transmission', $vehicle->transmission) == 'automatic' ? 'selected' : '' }}
                            >
                                Automatic
                            </option>

                        </select>

                        @error('transmission')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                </div>

            </div>



            <!-- PRICING -->

            <div class="form-section">

                <h3>
                    Pricing & Availability
                </h3>


                <div class="form-grid">


                    <!-- PRICE PER DAY -->

                    <div class="form-group">

                        <label>
                            Price Per Day *
                        </label>

                        <input
                            type="number"
                            name="price_per_day"
                            value="{{ old('price_per_day', $vehicle->price_per_day) }}"
                            placeholder="5000"
                            min="0"
                            step="0.01"
                        >

                        @error('price_per_day')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- PRICE PER HOUR -->

                    <div class="form-group">

                        <label>
                            Price Per Hour
                        </label>

                        <input
                            type="number"
                            name="price_per_hour"
                            value="{{ old('price_per_hour', $vehicle->price_per_hour) }}"
                            placeholder="500"
                            min="0"
                            step="0.01"
                        >

                        @error('price_per_hour')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label>
                            Status *
                        </label>

                        <select name="status">

                            <option
                                value="available"
                                {{ old('status', $vehicle->status) == 'available' ? 'selected' : '' }}
                            >
                                Available
                            </option>

                            <option
                                value="rented"
                                {{ old('status', $vehicle->status) == 'rented' ? 'selected' : '' }}
                            >
                                Rented
                            </option>

                            <option
                                value="maintenance"
                                {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}
                            >
                                Maintenance
                            </option>

                            <option
                                value="unavailable"
                                {{ old('status', $vehicle->status) == 'unavailable' ? 'selected' : '' }}
                            >
                                Unavailable
                            </option>

                        </select>

                        @error('status')
                            <span class="error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                </div>

            </div>



            <!-- VEHICLE IMAGE -->

            <div class="form-section">

                <h3>
                    Vehicle Image
                </h3>


                <div class="form-group">

                    <label>
                        Current Image
                    </label>


                    <div class="current-image">

                        @if($vehicle->image)

                            <img
                                src="{{ asset('images/vehicles/' . $vehicle->image) }}"
                                alt="{{ $vehicle->vehicle_name }}"
                            >

                        @else

                            <div class="no-image">

                                <i class="fa-solid fa-car"></i>

                            </div>

                        @endif

                    </div>


                    <br>


                    <label>
                        Replace Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        accept="image/*"
                    >

                    <small
                        style="color:#999;font-size:9px;margin-top:5px;"
                    >
                        Leave empty if you don't want to change the image.
                    </small>


                    @error('image')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>



            <!-- DESCRIPTION -->

            <div class="form-section">

                <h3>
                    Description
                </h3>


                <div class="form-group">

                    <textarea
                        name="description"
                        placeholder="Enter vehicle description..."
                    >{{ old('description', $vehicle->description) }}</textarea>


                    @error('description')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>



            <!-- BUTTONS -->

            <div class="form-actions">

                <a
                    href="{{ route('admin.vehicles.index') }}"
                    class="cancel-btn"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="save-btn"
                >

                    <i class="fa-solid fa-save"></i>

                    Update Vehicle

                </button>

            </div>


        </form>

    </div>

</div>

@endsection