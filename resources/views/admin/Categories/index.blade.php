@extends('layouts.admin')

@section('title', 'Vehicle Categories')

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

    .success-message {
        background: #eafaf0;
        color: #159447;
        padding: 13px 18px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 11px;
    }

    .category-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 22px;
    }

    .search-box {
        margin-bottom: 20px;
    }

    .search-box input {
        width: 330px;
        max-width: 100%;
        padding: 11px 14px;
        border: 1px solid #e5e5e5;
        border-radius: 7px;
        outline: none;
        font-size: 11px;
        box-sizing: border-box;
    }

    .search-box input:focus {
        border-color: #f4512a;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
    }

    .category-table th {
        text-align: left;
        font-size: 10px;
        color: #777;
        font-weight: 500;
        padding: 13px 10px;
        border-bottom: 1px solid #eee;
    }

    .category-table td {
        padding: 15px 10px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 11px;
        color: #444;
    }

    .category-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .category-image {
        width: 55px;
        height: 42px;
        object-fit: cover;
        border-radius: 6px;
    }

    .no-image {
        width: 55px;
        height: 42px;
        border-radius: 6px;
        background: #fff1ed;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .category-name {
        font-weight: 600;
        color: #222;
    }

    .category-slug {
        color: #999;
        font-size: 9px;
        margin-top: 3px;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
    }

    .status.active {
        background: #e8f8ef;
        color: #159447;
    }

    .status.inactive {
        background: #f5f5f5;
        color: #888;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #eee;
        border-radius: 6px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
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

    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #999;
        font-size: 12px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media(max-width: 800px) {

        .category-card {
            overflow-x: auto;
        }

        .category-table {
            min-width: 700px;
        }

        .page-header {
            align-items: flex-start;
            gap: 15px;
        }

    }

</style>


<!-- PAGE HEADER -->

<div class="page-header">

    <div>

        <h1>
            Vehicle Categories
        </h1>

        <p>
            Manage categories for your rental vehicles.
        </p>

    </div>


    <a
        href="{{ route('admin.categories.create') }}"
        class="add-btn"
    >

        <i class="fa-solid fa-plus"></i>

        Add Category

    </a>

</div>



<!-- SUCCESS MESSAGE -->

@if(session('success'))

    <div class="success-message">

        <i class="fa-solid fa-circle-check"></i>

        {{ session('success') }}

    </div>

@endif



<!-- CATEGORY CARD -->

<div class="category-card">


    <!-- SEARCH -->

    <div class="search-box">

        <input
            type="text"
            id="categorySearch"
            placeholder="Search categories..."
        >

    </div>



    @if($categories->count() > 0)

        <table class="category-table">

            <thead>

                <tr>

                    <th>
                        CATEGORY
                    </th>

                    <th>
                        DESCRIPTION
                    </th>

                    <th>
                        STATUS
                    </th>

                    <th>
                        CREATED
                    </th>

                    <th>
                        ACTION
                    </th>

                </tr>

            </thead>


            <tbody id="categoryTableBody">

                @foreach($categories as $category)

                    <tr>

                        <!-- CATEGORY -->

                        <td>

                            <div class="category-info">


                                @if($category->image)

                                    <img
                                        src="{{ asset('images/categories/' . $category->image) }}"
                                        class="category-image"
                                        alt="{{ $category->name }}"
                                    >

                                @else

                                    <div class="no-image">

                                        <i class="fa-solid fa-car"></i>

                                    </div>

                                @endif


                                <div>

                                    <div class="category-name">
                                        {{ $category->name }}
                                    </div>

                                    <div class="category-slug">
                                        {{ $category->slug }}
                                    </div>

                                </div>

                            </div>

                        </td>


                        <!-- DESCRIPTION -->

                        <td>

                            {{ Str::limit($category->description ?? 'No description', 50) }}

                        </td>


                        <!-- STATUS -->

                        <td>

                            @if($category->status)

                                <span class="status active">
                                    Active
                                </span>

                            @else

                                <span class="status inactive">
                                    Inactive
                                </span>

                            @endif

                        </td>


                        <!-- CREATED -->

                        <td>

                            {{ $category->created_at->format('d M Y') }}

                        </td>


                        <!-- ACTION -->

                        <td>

                            <div class="action-buttons">


                                <!-- VIEW -->

                                <a
                                    href="{{ route('admin.categories.show', $category->id) }}"
                                    class="action-btn view-btn"
                                    title="View"
                                >

                                    <i class="fa-regular fa-eye"></i>

                                </a>


                                <!-- EDIT -->

                                <a
                                    href="{{ route('admin.categories.edit', $category->id) }}"
                                    class="action-btn edit-btn"
                                    title="Edit"
                                >

                                    <i class="fa-solid fa-pen"></i>

                                </a>


                                <!-- DELETE -->

                                <form
                                    action="{{ route('admin.categories.destroy', $category->id) }}"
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


        <!-- PAGINATION -->

        <div class="pagination-wrapper">

            {{ $categories->links() }}

        </div>


    @else

        <div class="empty-state">

            <i
                class="fa-solid fa-layer-group"
                style="font-size:35px;margin-bottom:12px;"
            ></i>

            <br>

            No vehicle categories found.

        </div>

    @endif

</div>



<!-- DELETE MODAL -->

<div
    id="deleteModal"
    class="delete-modal"
    style="
        display:none;
        position:fixed;
        inset:0;
        z-index:9999;
        align-items:center;
        justify-content:center;
    "
>

    <div
        onclick="closeDeleteModal()"
        style="
            position:absolute;
            inset:0;
            background:rgba(0,0,0,.45);
            backdrop-filter:blur(3px);
        "
    ></div>


    <div
        style="
            position:relative;
            width:390px;
            max-width:calc(100% - 40px);
            background:#fff;
            border-radius:14px;
            padding:30px;
            text-align:center;
            box-shadow:0 20px 60px rgba(0,0,0,.2);
        "
    >

        <div
            style="
                width:58px;
                height:58px;
                margin:0 auto 18px;
                display:flex;
                align-items:center;
                justify-content:center;
                border-radius:50%;
                background:#fff1ed;
                color:#f4512a;
                font-size:22px;
            "
        >

            <i class="fa-solid fa-trash"></i>

        </div>


        <h2 style="margin:0;font-size:20px;">
            Delete Category?
        </h2>


        <p style="
            margin:10px 0 25px;
            color:#888;
            font-size:12px;
            line-height:1.6;
        ">

            Are you sure you want to delete this category?
            This action cannot be undone.

        </p>


        <div
            style="
                display:flex;
                justify-content:center;
                gap:10px;
            "
        >

            <button
                type="button"
                onclick="closeDeleteModal()"
                style="
                    border:none;
                    padding:11px 20px;
                    border-radius:7px;
                    font-size:11px;
                    cursor:pointer;
                    background:#f5f5f5;
                    color:#555;
                "
            >
                Cancel
            </button>


            <button
                type="button"
                onclick="confirmDelete()"
                style="
                    border:none;
                    padding:11px 20px;
                    border-radius:7px;
                    font-size:11px;
                    cursor:pointer;
                    background:#f4512a;
                    color:#fff;
                "
            >
                Delete Category
            </button>

        </div>

    </div>

</div>



<script>

    let deleteForm = null;


    function openDeleteModal(button)
    {
        deleteForm = button.closest('.delete-form');

        document.getElementById('deleteModal').style.display = 'flex';
    }


    function closeDeleteModal()
    {
        document.getElementById('deleteModal').style.display = 'none';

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
    | Search
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('categorySearch')
        .addEventListener('keyup', function () {

            let search = this.value.toLowerCase();

            let rows = document.querySelectorAll(
                '#categoryTableBody tr'
            );

            rows.forEach(function (row) {

                let text = row.innerText.toLowerCase();

                row.style.display =
                    text.includes(search)
                        ? ''
                        : 'none';

            });

        });


    /*
    |--------------------------------------------------------------------------
    | ESC close modal
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            closeDeleteModal();

        }

    });

</script>

@endsection