@extends('layouts.admin')

@section('title', 'Bookings')

@section('content')

<style>

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h1 {
        margin: 0;
        font-size: 24px;
        color: #222;
    }

    .page-header p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #888;
    }

    .add-btn {
        background: #f4512a;
        color: white;
        padding: 11px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .add-btn:hover {
        background: #d93f1d;
    }

    /* SUCCESS */

    .success-message {
        background: #eafaf0;
        color: #159447;
        padding: 13px 18px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 11px;
    }

    /* STATISTICS */

    .booking-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-label {
        color: #999;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .stat-value {
        color: #222;
        font-size: 22px;
        font-weight: 600;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 9px;
        background: #fff0eb;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    /* TABLE CARD */

    .booking-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 22px;
    }

    /* TOOLBAR */

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .search-box {
        position: relative;
        width: 320px;
    }

    .search-box i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        font-size: 11px;
    }

    .search-box input {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px 11px 35px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        outline: none;
        font-size: 10px;
    }

    .search-box input:focus {
        border-color: #f4512a;
    }

    .filter-select {
        padding: 10px 13px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        background: white;
        color: #555;
        font-size: 10px;
        outline: none;
    }

    /* TABLE */

    .table-wrapper {
        overflow-x: auto;
    }

    .booking-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .booking-table th {
        text-align: left;
        padding: 13px 10px;
        border-bottom: 1px solid #eee;
        color: #777;
        font-size: 9px;
        font-weight: 500;
    }

    .booking-table td {
        padding: 14px 10px;
        border-bottom: 1px solid #f1f1f1;
        color: #444;
        font-size: 10px;
        vertical-align: middle;
    }

    .booking-table tr:hover {
        background: #fcfcfc;
    }

    /* BOOKING NUMBER */

    .booking-number {
        color: #f4512a;
        font-weight: 600;
    }

    /* CUSTOMER */

    .customer-name {
        color: #222;
        font-weight: 600;
    }

    .customer-email {
        color: #999;
        font-size: 8px;
        margin-top: 3px;
    }

    /* VEHICLE */

    .vehicle-info {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .vehicle-image {
        width: 45px;
        height: 35px;
        border-radius: 5px;
        object-fit: cover;
    }

    .vehicle-placeholder {
        width: 45px;
        height: 35px;
        border-radius: 5px;
        background: #fff1ed;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .vehicle-name {
        color: #222;
        font-weight: 600;
    }

    .vehicle-number {
        color: #999;
        font-size: 8px;
        margin-top: 3px;
    }

    /* DATES */

    .date-value {
        color: #333;
        font-size: 9px;
    }

    .date-label {
        color: #999;
        font-size: 8px;
        margin-bottom: 3px;
    }

    /* AMOUNT */

    .amount {
        font-weight: 600;
        color: #222;
    }

    /* STATUS */

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 8px;
        text-transform: capitalize;
    }

    .status.pending {
        background: #fff6df;
        color: #c78b00;
    }

    .status.confirmed {
        background: #e9f5ff;
        color: #147ac2;
    }

    .status.active {
        background: #eee9ff;
        color: #6941c6;
    }

    .status.completed {
        background: #e8f8ef;
        color: #159447;
    }

    .status.cancelled {
        background: #fff0f0;
        color: #d93636;
    }

    /* PAYMENT */

    .payment {
        font-size: 8px;
        padding: 5px 8px;
        border-radius: 15px;
    }

    .payment.paid {
        background: #e8f8ef;
        color: #159447;
    }

    .payment.pending {
        background: #fff6df;
        color: #c78b00;
    }

    .payment.partial {
        background: #e9f5ff;
        color: #147ac2;
    }

    .payment.refunded {
        background: #f1f1f1;
        color: #777;
    }

    /* ACTIONS */

    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 31px;
        height: 31px;
        border: 1px solid #eee;
        border-radius: 6px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
        font-size: 10px;
    }

    .view-btn {
        color: #555;
    }

    .edit-btn {
        color: #555;
    }

    .delete-btn {
        color: #e74c3c;
    }

    .action-btn:hover {
        background: #f8f8f8;
    }

    /* EMPTY */

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
        font-size: 11px;
    }

    .empty-state i {
        font-size: 35px;
        color: #ddd;
        margin-bottom: 12px;
    }

    /* PAGINATION */

    .pagination-wrapper {
        margin-top: 20px;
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

    .modal-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,.45);
        backdrop-filter: blur(3px);
    }

    .modal-box {
        position: relative;
        width: 390px;
        max-width: calc(100% - 40px);
        background: white;
        border-radius: 14px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    .modal-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff1ed;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .modal-box h2 {
        margin: 0;
        font-size: 19px;
    }

    .modal-box p {
        color: #888;
        font-size: 11px;
        line-height: 1.6;
        margin: 10px 0 25px;
    }

    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .modal-cancel {
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        background: #f5f5f5;
        color: #555;
        cursor: pointer;
        font-size: 10px;
    }

    .modal-delete {
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        background: #f4512a;
        color: white;
        cursor: pointer;
        font-size: 10px;
    }


    @media(max-width: 900px) {

        .booking-stats {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media(max-width: 600px) {

        .booking-stats {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            width: 100%;
        }

    }

</style>


<!-- PAGE HEADER -->

<div class="page-header">

    <div>

        <h1>
            Bookings
        </h1>

        <p>
            Manage all vehicle rental bookings.
        </p>

    </div>


    <a
        href="{{ route('admin.bookings.create') }}"
        class="add-btn"
    >

        <i class="fa-solid fa-plus"></i>

        Add Booking

    </a>

</div>



<!-- SUCCESS MESSAGE -->

@if(session('success'))

    <div class="success-message">

        <i class="fa-solid fa-circle-check"></i>

        {{ session('success') }}

    </div>

@endif



<!-- STATISTICS -->

<div class="booking-stats">


    <div class="stat-card">

        <div>

            <div class="stat-label">
                Total Bookings
            </div>

            <div class="stat-value">
                {{ $bookings->total() }}
            </div>

        </div>

        <div class="stat-icon">

            <i class="fa-solid fa-calendar-check"></i>

        </div>

    </div>


    <div class="stat-card">

        <div>

            <div class="stat-label">
                Pending
            </div>

            <div class="stat-value">

                {{ $pendingBookings }}

            </div>

        </div>

        <div class="stat-icon">

            <i class="fa-solid fa-clock"></i>

        </div>

    </div>


    <div class="stat-card">

        <div>

            <div class="stat-label">
                Confirmed
            </div>

            <div class="stat-value">

                {{ $confirmedBookings }}

            </div>

        </div>

        <div class="stat-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>

    </div>


    <div class="stat-card">

        <div>

            <div class="stat-label">
                Completed
            </div>

            <div class="stat-value">

                {{ $completedBookings }}

            </div>

        </div>

        <div class="stat-icon">

            <i class="fa-solid fa-flag-checkered"></i>

        </div>

    </div>

</div>



<!-- BOOKING TABLE -->

<div class="booking-card">


    <!-- TOOLBAR -->

    <div class="toolbar">


        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                id="bookingSearch"
                placeholder="Search bookings..."
            >

        </div>


        <select
            id="statusFilter"
            class="filter-select"
        >

            <option value="">
                All Status
            </option>

            <option value="pending">
                Pending
            </option>

            <option value="confirmed">
                Confirmed
            </option>

            <option value="active">
                Active
            </option>

            <option value="completed">
                Completed
            </option>

            <option value="cancelled">
                Cancelled
            </option>

        </select>

    </div>



    @if($bookings->count() > 0)


        <div class="table-wrapper">

            <table class="booking-table">

                <thead>

                    <tr>

                        <th>
                            BOOKING
                        </th>

                        <th>
                            CUSTOMER
                        </th>

                        <th>
                            VEHICLE
                        </th>

                        <th>
                            RENTAL DATES
                        </th>

                        <th>
                            AMOUNT
                        </th>

                        <th>
                            PAYMENT
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            ACTION
                        </th>

                    </tr>

                </thead>


                <tbody id="bookingTableBody">


                    @foreach($bookings as $booking)

                        <tr
                            data-status="{{ strtolower($booking->status) }}"
                        >


                            <!-- BOOKING -->

                            <td>

                                <span class="booking-number">

                                    {{ $booking->booking_number }}

                                </span>

                            </td>


                            <!-- CUSTOMER -->

                            <td>

                                <div class="customer-name">

                                    {{ $booking->customer->first_name ?? '' }}
                                    {{ $booking->customer->last_name ?? '' }}

                                </div>

                                <div class="customer-email">

                                    {{ $booking->customer->email ?? 'N/A' }}

                                </div>

                            </td>


                            <!-- VEHICLE -->

                            <td>

                                <div class="vehicle-info">


                                    @if($booking->vehicle && $booking->vehicle->image)

                                        <img
                                            src="{{ asset('images/vehicles/' . $booking->vehicle->image) }}"
                                            class="vehicle-image"
                                            alt="{{ $booking->vehicle->name }}"
                                        >

                                    @else

                                        <div class="vehicle-placeholder">

                                            <i class="fa-solid fa-car"></i>

                                        </div>

                                    @endif


                                    <div>

                                        <div class="vehicle-name">

                                            {{ $booking->vehicle->name ?? 'N/A' }}

                                        </div>

                                        <div class="vehicle-number">

                                            {{ $booking->vehicle->vehicle_number ?? '' }}

                                        </div>

                                    </div>

                                </div>

                            </td>


                            <!-- DATES -->

                            <td>

                                <div class="date-label">
                                    PICKUP
                                </div>

                                <div class="date-value">

                                    {{ $booking->pickup_date->format('d M Y') }}

                                </div>

                                <div
                                    class="date-label"
                                    style="margin-top:5px;"
                                >
                                    DROP
                                </div>

                                <div class="date-value">

                                    {{ $booking->drop_date->format('d M Y') }}

                                </div>

                            </td>


                            <!-- AMOUNT -->

                            <td>

                                <span class="amount">

                                    ₹{{ number_format($booking->total_amount, 2) }}

                                </span>
                                @if($booking->coupon_code)
                                    <div class="date-label">
                                        {{ $booking->coupon_code }}:
                                        -₹{{ number_format($booking->discount_amount, 2) }}
                                    </div>
                                @endif

                            </td>


                            <!-- PAYMENT -->

                            <td>

                                <span
                                    class="payment {{ strtolower($booking->payment_status) }}"
                                >

                                    {{ ucfirst($booking->payment_status) }}

                                </span>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span
                                    class="status {{ strtolower($booking->status) }}"
                                >

                                    {{ ucfirst($booking->status) }}

                                </span>

                            </td>


                            <!-- ACTION -->

                            <td>

                                <div class="action-buttons">


                                    <!-- VIEW -->

                                    <a
                                        href="{{ route('admin.bookings.show', $booking->id) }}"
                                        class="action-btn view-btn"
                                        title="View"
                                    >

                                        <i class="fa-regular fa-eye"></i>

                                    </a>


                                    <!-- EDIT -->

                                    <a
                                        href="{{ route('admin.bookings.edit', $booking->id) }}"
                                        class="action-btn edit-btn"
                                        title="Edit"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <!-- DELETE -->

                                    <form
                                        action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                        method="POST"
                                        class="delete-form"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="button"
                                            class="action-btn delete-btn"
                                            onclick="openDeleteModal(this)"
                                            title="Delete"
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


        <!-- PAGINATION -->

        <div class="pagination-wrapper">

            {{ $bookings->links() }}

        </div>


    @else


        <div class="empty-state">

            <i class="fa-solid fa-calendar-xmark"></i>

            <div>
                No bookings found.
            </div>

            <div style="margin-top:7px;">

                Create your first booking using the
                <strong>Add Booking</strong>
                button.

            </div>

        </div>


    @endif


</div>



<!-- DELETE MODAL -->

<div
    id="deleteModal"
    class="delete-modal"
>

    <div
        class="modal-overlay"
        onclick="closeDeleteModal()"
    ></div>


    <div class="modal-box">


        <div class="modal-icon">

            <i class="fa-solid fa-trash"></i>

        </div>


        <h2>
            Delete Booking?
        </h2>


        <p>

            Are you sure you want to delete this booking?
            This action cannot be undone.

        </p>


        <div class="modal-actions">


            <button
                type="button"
                class="modal-cancel"
                onclick="closeDeleteModal()"
            >

                Cancel

            </button>


            <button
                type="button"
                class="modal-delete"
                onclick="confirmDelete()"
            >

                Delete Booking

            </button>


        </div>

    </div>

</div>



<script>

    let deleteForm = null;


    /*
    |--------------------------------------------------------------------------
    | DELETE MODAL
    |--------------------------------------------------------------------------
    */

    function openDeleteModal(button)
    {
        deleteForm =
            button.closest('.delete-form');

        document.getElementById('deleteModal')
            .style.display = 'flex';
    }


    function closeDeleteModal()
    {
        document.getElementById('deleteModal')
            .style.display = 'none';

        deleteForm = null;
    }


    function confirmDelete()
    {
        if (deleteForm) {

            deleteForm.submit();

        }
    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    const searchInput =
        document.getElementById('bookingSearch');

    const statusFilter =
        document.getElementById('statusFilter');

    const rows =
        document.querySelectorAll(
            '#bookingTableBody tr'
        );


    function filterBookings()
    {

        const search =
            searchInput.value.toLowerCase();

        const status =
            statusFilter.value.toLowerCase();


        rows.forEach(function(row)
        {

            const text =
                row.innerText.toLowerCase();

            const rowStatus =
                row.dataset.status;


            const matchesSearch =
                text.includes(search);


            const matchesStatus =
                !status ||
                rowStatus === status;


            if (
                matchesSearch &&
                matchesStatus
            ) {

                row.style.display = '';

            } else {

                row.style.display = 'none';

            }

        });

    }


    searchInput.addEventListener(
        'keyup',
        filterBookings
    );


    statusFilter.addEventListener(
        'change',
        filterBookings
    );


    /*
    |--------------------------------------------------------------------------
    | ESCAPE CLOSE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function(event)
        {

            if (event.key === 'Escape') {

                closeDeleteModal();

            }

        }
    );

</script>

@endsection