@extends('layouts.admin')

@section('title', 'Vehicles')

@section('content')

    <style>
        .vehicles-page {
            width: 100%;
        }

        /* DELETE MODAL */

        .delete-modal {
            display: none;

            position: fixed;
            inset: 0;

            z-index: 9999;

            align-items: center;
            justify-content: center;
        }

        .delete-modal.active {
            display: flex;
        }


        /* BACKGROUND */

        .delete-modal-overlay {
            position: absolute;
            inset: 0;

            background: rgba(0, 0, 0, 0.45);

            backdrop-filter: blur(3px);
        }


        /* MODAL */

        .delete-modal-box {

            position: relative;

            width: 390px;

            max-width: calc(100% - 40px);

            background: #ffffff;

            border-radius: 14px;

            padding: 30px;

            text-align: center;

            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);

            animation: deleteModalShow 0.2s ease;
        }


        @keyframes deleteModalShow {

            from {
                opacity: 0;
                transform: scale(0.92);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }

        }


        /* ICON */

        .delete-icon {

            width: 58px;
            height: 58px;

            margin: 0 auto 18px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #fff1ed;

            color: #f4512a;

            font-size: 22px;
        }


        /* TITLE */

        .delete-modal-box h2 {

            margin: 0;

            font-size: 20px;

            color: #222;
        }


        /* DESCRIPTION */

        .delete-modal-box p {

            margin: 10px 0 25px;

            color: #888;

            font-size: 12px;

            line-height: 1.6;
        }


        /* BUTTONS */

        .delete-modal-actions {

            display: flex;

            justify-content: center;

            gap: 10px;
        }


        .cancel-delete,
        .confirm-delete {

            border: none;

            padding: 11px 20px;

            border-radius: 7px;

            font-size: 11px;

            cursor: pointer;

            transition: 0.2s;
        }


        .cancel-delete {

            background: #f5f5f5;

            color: #555;
        }


        .cancel-delete:hover {

            background: #e9e9e9;
        }


        .confirm-delete {

            background: #f4512a;

            color: #fff;
        }


        .confirm-delete:hover {

            background: #d93f1d;
        }

        .vehicles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .vehicles-header h1 {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .vehicles-header p {
            color: #888;
            font-size: 12px;
            margin-top: 5px;
        }

        .add-vehicle-btn {
            background: #f4512a;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .add-vehicle-btn:hover {
            background: #d93f1d;
        }


        /* CARD */

        .vehicles-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
        }


        /* TOOLBAR */

        .vehicles-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .vehicle-search {
            width: 280px;
            position: relative;
        }

        .vehicle-search i {
            position: absolute;
            left: 13px;
            top: 12px;
            color: #aaa;
            font-size: 11px;
        }

        .vehicle-search input {
            width: 100%;
            height: 37px;
            border: 1px solid #eee;
            border-radius: 6px;
            padding-left: 35px;
            font-size: 10px;
            outline: none;
        }

        .vehicle-search input:focus {
            border-color: #f4512a;
        }


        /* TABLE */

        .vehicles-table {
            width: 100%;
            border-collapse: collapse;
        }

        .vehicles-table th {
            text-align: left;
            padding: 12px 10px;
            font-size: 9px;
            color: #999;
            font-weight: 500;
            border-bottom: 1px solid #eee;
        }

        .vehicles-table td {
            padding: 13px 10px;
            font-size: 10px;
            border-bottom: 1px solid #f2f2f2;
        }


        /* VEHICLE */

        .vehicle-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vehicle-image {
            width: 55px;
            height: 40px;
            border-radius: 6px;
            object-fit: cover;
            background: #f5f5f5;
        }

        .vehicle-placeholder {
            width: 55px;
            height: 40px;
            border-radius: 6px;
            background: #fff0eb;
            color: #f4512a;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vehicle-name {
            display: block;
            font-weight: 600;
            color: #333;
        }

        .vehicle-model {
            display: block;
            color: #999;
            font-size: 9px;
            margin-top: 2px;
        }


        /* STATUS */

        .vehicle-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 8px;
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


        /* ACTIONS */

        .vehicle-actions {
            display: flex;
            gap: 6px;
        }

        .vehicle-action {
            width: 29px;
            height: 29px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid #eee;
            border-radius: 6px;

            background: #fff;
            color: #777;

            font-size: 10px;
        }

        .vehicle-action:hover {
            border-color: #f4512a;
            color: #f4512a;
        }

        .vehicle-delete:hover {
            border-color: #e74c3c;
            color: #e74c3c;
        }


        /* ALERT */

        .success-message {
            background: #e9f8ef;
            color: #159957;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 11px;
        }


        /* PAGINATION */

        .pagination {
            margin-top: 20px;
        }


        @media(max-width: 800px) {

            .vehicles-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .vehicles-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .vehicle-search {
                width: 100%;
            }

            .vehicles-card {
                overflow-x: auto;
            }

            .vehicles-table {
                min-width: 850px;
            }
        }
    </style>


    <div class="vehicles-page">


        <!-- HEADER -->

        <div class="vehicles-header">

            <div>

                <h1>
                    Vehicles
                </h1>

                <p>
                    Manage your cars and bikes.
                </p>

            </div>


            <a href="{{ route('admin.vehicles.create') }}" class="add-vehicle-btn">

                <i class="fa-solid fa-plus"></i>

                Add Vehicle

            </a>

        </div>


        <!-- SUCCESS -->

        @if(session('success'))

            <div class="success-message">

                <i class="fa-solid fa-circle-check"></i>

                {{ session('success') }}

            </div>

        @endif


        <!-- VEHICLES CARD -->

        <div class="vehicles-card">


            <!-- TOOLBAR -->

            <div class="vehicles-toolbar">

                <div class="vehicle-search">

                    <i class="fa-solid fa-search"></i>

                    <input type="text" placeholder="Search vehicles...">

                </div>

            </div>


            <!-- TABLE -->

            <table class="vehicles-table">

                <thead>

                    <tr>

                        <th>
                            VEHICLE
                        </th>

                        <th>
                            NUMBER
                        </th>

                        <th>
                            TYPE
                        </th>

                        <th>
                            FUEL
                        </th>

                        <th>
                            PRICE / DAY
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

                    @forelse($vehicles as $vehicle)

                        <tr>


                            <!-- VEHICLE -->

                            <td>

                                <div class="vehicle-info">


                                    @if($vehicle->image)

                                        <img src="{{ asset('images/vehicles/' . $vehicle->image) }}" class="vehicle-image"
                                            alt="{{ $vehicle->vehicle_name }}">

                                    @else

                                        <div class="vehicle-placeholder">

                                            <i class="fa-solid fa-car"></i>

                                        </div>

                                    @endif


                                    <div>

                                        <span class="vehicle-name">

                                            {{ $vehicle->vehicle_name }}

                                        </span>

                                        <span class="vehicle-model">

                                            {{ $vehicle->brand }}
                                            {{ $vehicle->model }}

                                        </span>

                                    </div>

                                </div>

                            </td>


                            <!-- NUMBER -->

                            <td>

                                {{ $vehicle->vehicle_number }}

                            </td>


                            <!-- TYPE -->

                            <td>

                                {{ ucfirst($vehicle->vehicle_type) }}

                            </td>


                            <!-- FUEL -->

                            <td>

                                {{ ucfirst($vehicle->fuel_type) }}

                            </td>


                            <!-- PRICE -->

                            <td>

                                ₹{{ number_format($vehicle->price_per_day, 2) }}

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span class="vehicle-status {{ $vehicle->status }}">

                                    {{ ucfirst($vehicle->status) }}

                                </span>

                            </td>


                            <!-- ACTION -->

                            <td>

                                <div class="vehicle-actions">


                                    <!-- VIEW -->

                                    <a href="{{ route('admin.vehicles.show', $vehicle->id) }}" class="vehicle-action"
                                        title="View">

                                        <i class="fa-solid fa-eye"></i>

                                    </a>


                                    <!-- EDIT -->

                                    <a href="{{ route('admin.vehicles.edit', $vehicle->id) }}" class="vehicle-action"
                                        title="Edit">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <!-- DELETE -->

                                    <form action="{{ route('admin.vehicles.destroy', $vehicle->id) }}" method="POST"
                                        class="delete-form" style="display:inline;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="button" class="delete-btn" onclick="openDeleteModal(this)">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>


                                </div>

                            </td>


                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" style="text-align:center;padding:50px;color:#999;">

                                <i class="fa-solid fa-car" style="font-size:30px;margin-bottom:10px;display:block;"></i>

                                No vehicles found.

                                <br>

                                <a href="{{ route('admin.vehicles.create') }}" style="color:#f4512a;">
                                    Add your first vehicle
                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            <!-- PAGINATION -->

            <div class="pagination">

                {{ $vehicles->links() }}

            </div>


        </div>

    </div>
    <!-- DELETE CONFIRMATION MODAL -->

    <div id="deleteModal" class="delete-modal">

        <div class="delete-modal-overlay" onclick="closeDeleteModal()">
        </div>

        <div class="delete-modal-box">

            <div class="delete-icon">

                <i class="fa-solid fa-trash"></i>

            </div>

            <h2>
                Delete Vehicle?
            </h2>

            <p>
                Are you sure you want to delete this vehicle?
                This action cannot be undone.
            </p>

            <div class="delete-modal-actions">

                <button type="button" class="cancel-delete" onclick="closeDeleteModal()">

                    Cancel

                </button>

                <button type="button" class="confirm-delete" onclick="confirmDelete()">

                    Delete Vehicle

                </button>

            </div>

        </div>

    </div>

<script>

    let deleteForm = null;


    function openDeleteModal(button) {

        deleteForm = button.closest('.delete-form');

        document
            .getElementById('deleteModal')
            .classList.add('active');

    }


    function closeDeleteModal() {

        document
            .getElementById('deleteModal')
            .classList.remove('active');

        deleteForm = null;

    }


    function confirmDelete() {

        if (deleteForm) {

            deleteForm.submit();

        }

    }


    // Close modal with ESC key

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            closeDeleteModal();

        }

    });

</script>   
@endsection