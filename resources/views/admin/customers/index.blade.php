@extends('layouts.admin')

@section('title', 'Customers')

@section('content')

<style>
    .customers-page {
        width: 100%;
    }

    .customers-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .customers-header h1 {
        font-size: 24px;
        margin: 0;
    }

    .customers-header p {
        color: #888;
        font-size: 12px;
        margin-top: 5px;
    }

    .customer-count {
        background: #fff0eb;
        color: #f4512a;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .customers-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
    }

    .customers-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 15px;
    }

    .search-box {
        position: relative;
        width: 280px;
    }

    .search-box i {
        position: absolute;
        left: 13px;
        top: 13px;
        color: #aaa;
        font-size: 12px;
    }

    .search-box input {
        width: 100%;
        height: 38px;
        border: 1px solid #eee;
        border-radius: 6px;
        padding: 0 12px 0 35px;
        outline: none;
        font-size: 11px;
    }

    .search-box input:focus {
        border-color: #f4512a;
    }

    .customers-table {
        width: 100%;
        border-collapse: collapse;
    }

    .customers-table th {
        text-align: left;
        padding: 12px 10px;
        font-size: 9px;
        font-weight: 500;
        color: #999;
        border-bottom: 1px solid #eee;
    }

    .customers-table td {
        padding: 14px 10px;
        font-size: 10px;
        border-bottom: 1px solid #f2f2f2;
    }

    .customer-details {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .customer-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #f4512a;
        color: #fff;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 11px;
        font-weight: 600;
    }

    .customer-name {
        font-weight: 600;
        color: #333;
    }

    .customer-email {
        display: block;
        color: #999;
        font-size: 9px;
        margin-top: 2px;
    }

    .customer-status {
        display: inline-block;
        background: #e9f8ef;
        color: #159957;
        padding: 5px 9px;
        border-radius: 15px;
        font-size: 8px;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 30px;
        height: 30px;
        border: 1px solid #eee;
        border-radius: 6px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #777;
        font-size: 10px;
        background: #fff;
    }

    .action-btn:hover {
        border-color: #f4512a;
        color: #f4512a;
    }

    .delete-btn:hover {
        border-color: #e74c3c;
        color: #e74c3c;
    }

    .alert-success {
        background: #e9f8ef;
        color: #159957;
        border-radius: 7px;
        padding: 12px 15px;
        font-size: 11px;
        margin-bottom: 20px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media(max-width: 800px) {

        .customers-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .customers-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .search-box {
            width: 100%;
        }

        .customers-card {
            overflow-x: auto;
        }

        .customers-table {
            min-width: 750px;
        }
    }
</style>


<div class="customers-page">


    <!-- HEADER -->

    <div class="customers-header">

        <div>

            <h1>
                Customers
            </h1>

            <p>
                Manage all registered customers.
            </p>

        </div>

        <div class="customer-count">

            {{ $customers->total() }}

            Customers

        </div>

    </div>


    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

        <div class="alert-success">

            <i class="fa-solid fa-circle-check"></i>

            {{ session('success') }}

        </div>

    @endif


    <!-- CUSTOMER CARD -->

    <div class="customers-card">


        <div class="customers-toolbar">

            <div class="search-box">

                <i class="fa-solid fa-search"></i>

                <input
                    type="text"
                    placeholder="Search customers..."
                >

            </div>

        </div>


        <table class="customers-table">

            <thead>

                <tr>

                    <th>
                        CUSTOMER
                    </th>

                    <th>
                        PHONE
                    </th>

                    <th>
                        EMAIL
                    </th>

                    <th>
                        REGISTERED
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

                @forelse($customers as $customer)

                    <tr>

                        <td>

                            <div class="customer-details">

                                <div class="customer-avatar">

                                    {{ strtoupper(substr($customer->first_name, 0, 1)) }}

                                </div>

                                <div>

                                    <span class="customer-name">

                                        {{ $customer->first_name }}
                                        {{ $customer->last_name }}

                                    </span>

                                    <span class="customer-email">

                                        Customer #{{ $customer->id }}

                                    </span>

                                </div>

                            </div>

                        </td>


                        <td>

                            {{ $customer->phone }}

                        </td>


                        <td>

                            {{ $customer->email }}

                        </td>


                        <td>

                            {{ $customer->created_at->format('d M Y') }}

                        </td>


                        <td>

                            <span class="customer-status">

                                Active

                            </span>

                        </td>


                        <td>

                            <div class="action-buttons">


                                <!-- VIEW -->

                                <a
                                    href="{{ route('admin.customers.show', $customer->id) }}"
                                    class="action-btn"
                                    title="View"
                                >

                                    <i class="fa-solid fa-eye"></i>

                                </a>


                                <!-- DELETE -->

                                <form
                                    action="{{ route('admin.customers.destroy', $customer->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this customer?')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="action-btn delete-btn"
                                        title="Delete"
                                    >

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </form>


                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" style="text-align:center;padding:40px;color:#999;">

                            No customers found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>


        <!-- PAGINATION -->

        <div class="pagination-wrapper">

            {{ $customers->links() }}

        </div>


    </div>

</div>

@endsection