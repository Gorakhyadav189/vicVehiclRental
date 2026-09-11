@extends('layouts.admin')

@section('title', 'Vehicle Details')

@section('content')

<style>

    .vehicle-details-page {
        width: 100%;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 24px;
        margin: 0;
        color: #222;
    }

    .page-header p {
        margin-top: 5px;
        color: #888;
        font-size: 12px;
    }

    .header-actions {
        display: flex;
        gap: 8px;
    }

    .header-btn {
        padding: 9px 15px;
        border-radius: 6px;
        font-size: 10px;
        border: 1px solid #eee;
        background: #fff;
        color: #555;
    }

    .header-btn:hover {
        border-color: #f4512a;
        color: #f4512a;
    }

    .edit-btn {
        background: #f4512a;
        color: #fff;
        border-color: #f4512a;
    }

    .edit-btn:hover {
        background: #d93f1d;
        color: #fff;
    }


    /* MAIN GRID */

    .vehicle-details-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 20px;
    }


    /* IMAGE CARD */

    .vehicle-image-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
    }

    .vehicle-main-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 8px;
        background: #f5f5f5;
    }

    .vehicle-image-placeholder {
        width: 100%;
        height: 300px;
        border-radius: 8px;
        background: #fff0eb;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #f4512a;
        font-size: 60px;
    }


    /* VEHICLE TITLE */

    .vehicle-title {
        margin-top: 20px;
    }

    .vehicle-title h2 {
        font-size: 20px;
        margin: 0;
        color: #222;
    }

    .vehicle-title p {
        color: #999;
        font-size: 11px;
        margin-top: 5px;
    }


    /* STATUS */

    .status {
        display: inline-block;
        margin-top: 12px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
    }

    .available {
        background: #e9f8ef;
        color: #159957;
    }

    .rented {
        background: #e8f2ff;
        color: #2878d4;
    }

    .maintenance {
        background: #fff5dc;
        color: #d68b00;
    }

    .unavailable {
        background: #ffeaea;
        color: #d63636;
    }


    /* INFORMATION CARD */

    .vehicle-info-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }

    .info-section {
        margin-bottom: 28px;
    }

    .info-section:last-child {
        margin-bottom: 0;
    }

    .info-section h3 {
        font-size: 13px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        color: #333;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .info-item label {
        display: block;
        color: #999;
        font-size: 9px;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .info-item span {
        display: block;
        color: #333;
        font-size: 11px;
        font-weight: 500;
    }


    /* PRICE */

    .price-box {
        background: #fff7f4;
        border: 1px solid #ffe4db;
        border-radius: 8px;
        padding: 15px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7px 0;
    }

    .price-row span:first-child {
        color: #888;
        font-size: 10px;
    }

    .price-row span:last-child {
        color: #f4512a;
        font-size: 13px;
        font-weight: 600;
    }


    /* DESCRIPTION */

    .description {
        color: #777;
        font-size: 10px;
        line-height: 1.7;
    }


    @media(max-width: 900px) {

        .vehicle-details-grid {
            grid-template-columns: 1fr;
        }

    }

    @media(max-width: 600px) {

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="vehicle-details-page">


    <!-- HEADER -->

    <div class="page-header">

        <div>

            <h1>
                Vehicle Details
            </h1>

            <p>
                View complete information about this vehicle.
            </p>

        </div>


        <div class="header-actions">

            <a
                href="{{ route('admin.vehicles.index') }}"
                class="header-btn"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>


            <a
                href="{{ route('admin.vehicles.edit', $vehicle->id) }}"
                class="header-btn edit-btn"
            >

                <i class="fa-solid fa-pen"></i>

                Edit Vehicle

            </a>

        </div>

    </div>



    <!-- DETAILS GRID -->

    <div class="vehicle-details-grid">


        <!-- LEFT SIDE -->

        <div class="vehicle-image-card">


            @if($vehicle->image)

                <img
                    src="{{ asset('images/vehicles/' . $vehicle->image) }}"
                    alt="{{ $vehicle->vehicle_name }}"
                    class="vehicle-main-image"
                >

            @else

                <div class="vehicle-image-placeholder">

                    <i class="fa-solid fa-car"></i>

                </div>

            @endif


            <div class="vehicle-title">

                <h2>
                    {{ $vehicle->vehicle_name }}
                </h2>

                <p>
                    {{ $vehicle->brand }}
                    {{ $vehicle->model }}
                </p>


                <span class="status {{ $vehicle->status }}">

                    {{ ucfirst($vehicle->status) }}

                </span>

            </div>


        </div>



        <!-- RIGHT SIDE -->

        <div class="vehicle-info-card">


            <!-- BASIC INFORMATION -->

            <div class="info-section">

                <h3>
                    Basic Information
                </h3>


                <div class="info-grid">


                    <div class="info-item">

                        <label>
                            Vehicle Name
                        </label>

                        <span>
                            {{ $vehicle->vehicle_name }}
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            Brand
                        </label>

                        <span>
                            {{ $vehicle->brand }}
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            Model
                        </label>

                        <span>
                            {{ $vehicle->model }}
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            Vehicle Number
                        </label>

                        <span>
                            {{ $vehicle->vehicle_number }}
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            Vehicle Type
                        </label>

                        <span>
                            {{ ucfirst($vehicle->vehicle_type) }}
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            Seats
                        </label>

                        <span>
                            {{ $vehicle->seats ?? 'N/A' }}
                        </span>

                    </div>


                </div>

            </div>



            <!-- SPECIFICATIONS -->

            <div class="info-section">

                <h3>
                    Specifications
                </h3>


                <div class="info-grid">


                    <div class="info-item">

                        <label>
                            Fuel Type
                        </label>

                        <span>
                            {{ ucfirst($vehicle->fuel_type) }}
                        </span>

                    </div>


                    <div class="info-item">

                        <label>
                            Transmission
                        </label>

                        <span>

                            {{ $vehicle->transmission
                                ? ucfirst($vehicle->transmission)
                                : 'N/A'
                            }}

                        </span>

                    </div>


                </div>

            </div>



            <!-- PRICING -->

            <div class="info-section">

                <h3>
                    Pricing
                </h3>


                <div class="price-box">


                    <div class="price-row">

                        <span>
                            Price Per Day
                        </span>

                        <span>
                            ₹{{ number_format($vehicle->price_per_day, 2) }}
                        </span>

                    </div>


                    <div class="price-row">

                        <span>
                            Price Per Hour
                        </span>

                        <span>

                            @if($vehicle->price_per_hour)

                                ₹{{ number_format($vehicle->price_per_hour, 2) }}

                            @else

                                N/A

                            @endif

                        </span>

                    </div>


                </div>

            </div>



            <!-- DESCRIPTION -->

            <div class="info-section">

                <h3>
                    Description
                </h3>


                <div class="description">

                    @if($vehicle->description)

                        {{ $vehicle->description }}

                    @else

                        No description available.

                    @endif

                </div>

            </div>


        </div>


    </div>


</div>

@endsection