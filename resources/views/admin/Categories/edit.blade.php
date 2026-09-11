@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')

<style>

    .category-form-page {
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
        font-size: 12px;
        color: #888;
    }

    .back-btn {
        padding: 10px 16px;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        color: #555;
        background: #fff;
        text-decoration: none;
        font-size: 10px;
    }

    .back-btn:hover {
        border-color: #f4512a;
        color: #f4512a;
    }

    .form-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 25px;
    }

    .form-section {
        margin-bottom: 28px;
    }

    .form-section h3 {
        margin: 0 0 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
        color: #333;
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
        color: #555;
        margin-bottom: 7px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #e5e5e5;
        border-radius: 6px;
        outline: none;
        font-family: inherit;
        font-size: 10px;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #f4512a;
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .error {
        color: #e74c3c;
        font-size: 9px;
        margin-top: 5px;
    }

    .current-image {
        width: 180px;
        height: 110px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eee;
        margin-bottom: 12px;
    }

    .status-box {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .status-box input {
        width: 16px;
        height: 16px;
        accent-color: #f4512a;
    }

    .status-box label {
        margin: 0;
    }

    .image-preview {
        width: 180px;
        height: 110px;
        margin-top: 12px;
        border-radius: 8px;
        display: none;
        overflow: hidden;
        border: 1px solid #eee;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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
        background: #fff;
        color: #666;
        text-decoration: none;
        font-size: 10px;
    }

    .update-btn {
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        background: #f4512a;
        color: #fff;
        font-size: 10px;
        cursor: pointer;
    }

    .update-btn:hover {
        background: #d93f1d;
    }

    @media(max-width: 700px) {

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

    }

</style>


<div class="category-form-page">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>

            <h1>
                Edit Category
            </h1>

            <p>
                Update vehicle category information.
            </p>

        </div>

        <a
            href="{{ route('admin.categories.index') }}"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Categories

        </a>

    </div>


    <!-- FORM CARD -->

    <div class="form-card">

        <form
            action="{{ route('admin.categories.update', $category->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            @method('PUT')


            <!-- BASIC INFORMATION -->

            <div class="form-section">

                <h3>
                    Category Information
                </h3>

                <div class="form-grid">


                    <!-- NAME -->

                    <div class="form-group">

                        <label>
                            Category Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            placeholder="e.g. SUV"
                        >

                        @error('name')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label>
                            Status
                        </label>

                        <div class="status-box">

                            <input
                                type="checkbox"
                                name="status"
                                value="1"
                                id="status"
                                {{ old('status', $category->status) ? 'checked' : '' }}
                            >

                            <label for="status">
                                Active
                            </label>

                        </div>

                    </div>


                    <!-- DESCRIPTION -->

                    <div class="form-group full">

                        <label>
                            Description
                        </label>

                        <textarea
                            name="description"
                            placeholder="Enter category description..."
                        >{{ old('description', $category->description) }}</textarea>

                        @error('description')

                            <span class="error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- IMAGE -->

            <div class="form-section">

                <h3>
                    Category Image
                </h3>


                <div class="form-group">

                    <label>
                        Current Image
                    </label>


                    @if($category->image)

                        <img
                            src="{{ asset('images/categories/' . $category->image) }}"
                            alt="{{ $category->name }}"
                            class="current-image"
                        >

                    @else

                        <div
                            style="
                                width:180px;
                                height:110px;
                                border-radius:8px;
                                background:#fff1ed;
                                color:#f4512a;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                font-size:35px;
                                margin-bottom:12px;
                            "
                        >

                            <i class="fa-solid fa-car"></i>

                        </div>

                    @endif


                    <label>
                        Replace Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="categoryImage"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small
                        style="
                            color:#999;
                            font-size:9px;
                            margin-top:6px;
                        "
                    >
                        Leave empty if you don't want to change the image.
                        JPG, JPEG, PNG or WEBP. Maximum 2MB.
                    </small>


                    @error('image')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror


                    <!-- NEW IMAGE PREVIEW -->

                    <div
                        class="image-preview"
                        id="imagePreview"
                    >

                        <img
                            id="previewImage"
                            src=""
                            alt="New Image Preview"
                        >

                    </div>

                </div>

            </div>


            <!-- ACTIONS -->

            <div class="form-actions">

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="cancel-btn"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="update-btn"
                >

                    <i class="fa-solid fa-save"></i>

                    Update Category

                </button>

            </div>

        </form>

    </div>

</div>


<script>

    const imageInput =
        document.getElementById('categoryImage');

    const imagePreview =
        document.getElementById('imagePreview');

    const previewImage =
        document.getElementById('previewImage');


    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function (event) {

                previewImage.src =
                    event.target.result;

                imagePreview.style.display =
                    'flex';

            };

            reader.readAsDataURL(file);

        } else {

            imagePreview.style.display =
                'none';

        }

    });

</script>

@endsection