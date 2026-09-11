@extends('layouts.admin')

@section('title', 'Category Details')

@section('content')

<style>

    .category-details-page {
        max-width: 1000px;
    }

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
        color: #888;
        font-size: 12px;
    }

    .header-actions {
        display: flex;
        gap: 8px;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .back-btn {
        background: #fff;
        border: 1px solid #ddd;
        color: #555;
    }

    .edit-btn {
        background: #f4512a;
        color: #fff;
    }

    .edit-btn:hover {
        background: #d93f1d;
    }

    .details-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }

    .category-top {
        display: flex;
        gap: 25px;
        padding-bottom: 25px;
        border-bottom: 1px solid #eee;
    }

    .category-image {
        width: 240px;
        height: 160px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    .no-image {
        width: 240px;
        height: 160px;
        border-radius: 10px;
        background: #fff1ed;
        color: #f4512a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
    }

    .category-info h2 {
        margin: 5px 0 8px;
        font-size: 22px;
        color: #222;
    }

    .category-info .slug {
        color: #999;
        font-size: 10px;
        margin-bottom: 15px;
    }

    .status {
        display: inline-block;
        padding: 6px 12px;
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

    .details-section {
        padding-top: 25px;
    }

    .details-section h3 {
        margin: 0 0 18px;
        font-size: 14px;
        color: #222;
    }

    .description {
        background: #fafafa;
        border-radius: 7px;
        padding: 15px;
        color: #666;
        font-size: 11px;
        line-height: 1.7;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .info-box {
        background: #fafafa;
        border-radius: 7px;
        padding: 15px;
    }

    .info-box .label {
        display: block;
        color: #999;
        font-size: 9px;
        margin-bottom: 6px;
    }

    .info-box .value {
        color: #222;
        font-size: 11px;
        font-weight: 600;
    }

    @media(max-width: 700px) {

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .category-top {
            flex-direction: column;
        }

        .category-image,
        .no-image {
            width: 100%;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="category-details-page">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>

            <h1>
                Category Details
            </h1>

            <p>
                View vehicle category information.
            </p>

        </div>


        <div class="header-actions">

            <a
                href="{{ route('admin.categories.index') }}"
                class="btn back-btn"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>


            <a
                href="{{ route('admin.categories.edit', $category->id) }}"
                class="btn edit-btn"
            >

                <i class="fa-solid fa-pen"></i>

                Edit Category

            </a>

        </div>

    </div>



    <!-- DETAILS CARD -->

    <div class="details-card">


        <!-- CATEGORY TOP -->

        <div class="category-top">


            @if($category->image)

                <img
                    src="{{ asset('images/categories/' . $category->image) }}"
                    alt="{{ $category->name }}"
                    class="category-image"
                >

            @else

                <div class="no-image">

                    <i class="fa-solid fa-car"></i>

                </div>

            @endif


            <div class="category-info">

                <h2>
                    {{ $category->name }}
                </h2>


                <div class="slug">

                    Slug:
                    {{ $category->slug }}

                </div>


                @if($category->status)

                    <span class="status active">
                        Active
                    </span>

                @else

                    <span class="status inactive">
                        Inactive
                    </span>

                @endif

            </div>


        </div>



        <!-- DESCRIPTION -->

        <div class="details-section">

            <h3>
                Description
            </h3>


            <div class="description">

                @if($category->description)

                    {{ $category->description }}

                @else

                    No description available.

                @endif

            </div>

        </div>



        <!-- INFORMATION -->

        <div class="details-section">

            <h3>
                Category Information
            </h3>


            <div class="info-grid">


                <div class="info-box">

                    <span class="label">
                        Category ID
                    </span>

                    <span class="value">
                        #{{ $category->id }}
                    </span>

                </div>


                <div class="info-box">

                    <span class="label">
                        Created At
                    </span>

                    <span class="value">
                        {{ $category->created_at->format('d M Y, h:i A') }}
                    </span>

                </div>


                <div class="info-box">

                    <span class="label">
                        Last Updated
                    </span>

                    <span class="value">
                        {{ $category->updated_at->format('d M Y, h:i A') }}
                    </span>

                </div>


            </div>

        </div>


    </div>

</div>

@endsection