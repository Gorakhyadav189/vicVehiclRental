@include('components.header')

<style>
    .profile-page {
        min-height: calc(100vh - 70px);
        background: #f6f8fc;
        padding: 50px 0 70px;
    }

    .profile-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e9edf5;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.07);
    }

    /* Cover */
    .profile-cover {
        height: 190px;
        background: linear-gradient(
            135deg,
            #4f46e5 0%,
            #6366f1 50%,
            #7c3aed 100%
        );
        position: relative;
    }

    .profile-cover::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        top: -160px;
        right: -80px;
    }

    .profile-cover::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        bottom: -150px;
        left: -70px;
    }

    /* Avatar */
    .profile-avatar-wrapper {
        position: absolute;
        z-index: 2;
        left: 50%;
        bottom: -55px;
        transform: translateX(-50%);
    }

    .profile-avatar {
        width: 115px;
        height: 115px;
        border-radius: 50%;
        background: #fff;
        border: 6px solid #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18);

        display: flex;
        align-items: center;
        justify-content: center;

        color: #4f46e5;
        font-size: 45px;
    }

    /* Profile Intro */
    .profile-intro {
        padding: 75px 30px 30px;
        text-align: center;
    }

    .profile-intro h2 {
        margin: 0;
        font-size: 27px;
        font-weight: 700;
        color: #172033;
    }

    .profile-email {
        margin-top: 7px;
        color: #7b8497;
        font-size: 15px;
    }

    .profile-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 14px;
        padding: 6px 13px;
        border-radius: 30px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 13px;
        font-weight: 600;
    }

    /* Details */
    .details-card {
        margin-top: 24px;
        background: #fff;
        border-radius: 20px;
        padding: 32px;
        border: 1px solid #e9edf5;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06);
    }

    .details-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }

    .details-title-wrapper {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .details-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #eef2ff;
        color: #4f46e5;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 18px;
    }

    .details-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #172033;
    }

    .details-subtitle {
        margin: 3px 0 0;
        color: #8a93a5;
        font-size: 13px;
    }

    /* Form */
    .form-group {
        margin-bottom: 22px;
    }

    .form-label-custom {
        display: block;
        margin-bottom: 8px;
        color: #4b5563;
        font-size: 14px;
        font-weight: 600;
    }

    .form-control-custom {
        width: 100%;
        height: 48px;
        padding: 0 15px;

        border: 1px solid #dfe4ec;
        border-radius: 10px;
        background: #fff;

        color: #172033;
        font-size: 14px;

        transition: all 0.2s ease;
    }

    .form-control-custom:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
    }

    .form-control-custom[readonly] {
        background: #f8f9fc;
        color: #8a93a5;
        cursor: not-allowed;
    }

    /* File Input */
    input[type="file"].form-control-custom {
        padding: 11px 15px;
        height: auto;
        min-height: 48px;
        cursor: pointer;
    }

    /* User ID */
    .user-id-box {
        background: #f8f9fc;
        border: 1px solid #e8ebf2;
        border-radius: 10px;
        min-height: 48px;

        display: flex;
        align-items: center;

        padding: 0 15px;

        color: #5f687a;
        font-size: 14px;
        font-weight: 600;
    }

    /* License */
    .license-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 10px;
        padding: 7px 12px;
        border-radius: 8px;
        background: #ecfdf5;
        color: #047857;
        font-size: 12px;
        font-weight: 600;
    }

    .license-status.not-uploaded {
        background: #fff7ed;
        color: #c2410c;
    }

    .license-view-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 10px;
        padding: 8px 13px;
        border-radius: 8px;
        background: #eef2ff;
        color: #4f46e5;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .license-view-btn:hover {
        background: #e0e7ff;
        color: #4338ca;
    }

    .form-help-text {
        display: block;
        margin-top: 7px;
        color: #8a93a5;
        font-size: 12px;
        line-height: 1.5;
    }

    /* Buttons */
    .profile-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 8px;
        margin-top: 10px;
        border-top: 1px solid #edf0f5;
    }

    .btn-update {
        border: none;
        background: #4f46e5;
        color: #fff;

        height: 46px;
        padding: 0 22px;

        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;

        transition: all 0.2s ease;
    }

    .btn-update:hover {
        background: #4338ca;
        transform: translateY(-1px);
        color: #fff;
    }

    .btn-cancel {
        height: 46px;
        padding: 0 22px;

        border-radius: 9px;
        border: 1px solid #dfe4ec;

        background: #fff;
        color: #596273;

        text-decoration: none;
        display: inline-flex;
        align-items: center;

        font-size: 14px;
        font-weight: 600;

        transition: all 0.2s ease;
    }

    .btn-cancel:hover {
        background: #f8f9fc;
        color: #333;
    }

    /* Alerts */
    .alert-custom {
        border: none;
        border-radius: 10px;
        font-size: 14px;
    }

    /* Validation */
    .invalid-feedback-custom {
        display: block;
        margin-top: 6px;
        color: #dc3545;
        font-size: 12px;
    }

    /* Mobile */
    @media (max-width: 767px) {

        .profile-page {
            padding: 25px 0 45px;
        }

        .profile-cover {
            height: 160px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            font-size: 38px;
        }

        .profile-avatar-wrapper {
            bottom: -48px;
        }

        .profile-intro {
            padding: 65px 20px 25px;
        }

        .profile-intro h2 {
            font-size: 23px;
        }

        .details-card {
            padding: 22px 18px;
        }

        .details-header {
            align-items: flex-start;
        }

        .profile-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-update,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>


<div class="profile-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-9 col-md-11">


                {{-- Success Message --}}
                @if(session('success'))

                    <div class="alert alert-success alert-custom mb-4">

                        <i class="fas fa-check-circle me-2"></i>

                        {{ session('success') }}

                    </div>

                @endif


                {{-- Validation Errors --}}
                @if($errors->any())

                    <div class="alert alert-danger alert-custom mb-4">

                        <strong>Please fix the following:</strong>

                        <ul class="mb-0 mt-2">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                {{-- ============================= --}}
                {{-- PROFILE HEADER --}}
                {{-- ============================= --}}

                <div class="profile-card">

                    <div class="profile-cover">

                        <div class="profile-avatar-wrapper">

                            <div class="profile-avatar">

                                <i class="fas fa-user"></i>

                            </div>

                        </div>

                    </div>


                    <div class="profile-intro">

                        <h2>

                            {{ $user->first_name }}

                            {{ $user->last_name ?? '' }}

                        </h2>


                        <div class="profile-email">

                            <i class="fas fa-envelope me-1"></i>

                            {{ $user->email }}

                        </div>


                        <div class="profile-badge">

                            <i class="fas fa-user-check"></i>

                            Customer Account

                        </div>

                    </div>

                </div>


                {{-- ============================= --}}
                {{-- PERSONAL INFORMATION --}}
                {{-- ============================= --}}

                <div class="details-card">

                    <div class="details-header">

                        <div class="details-title-wrapper">

                            <div class="details-icon">

                                <i class="fas fa-user"></i>

                            </div>


                            <div>

                                <h3 class="details-title">

                                    Personal Information

                                </h3>


                                <p class="details-subtitle">

                                    Update your personal account information

                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- File upload requires multipart/form-data --}}

                    <form
                        action="{{ route('profile.update', ['id' => Auth::id()]) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        @csrf

                        @method('PUT')


                        {{-- User ID --}}
                        <div class="form-group">

                            <label class="form-label-custom">

                                User ID

                            </label>


                            <div class="user-id-box">

                                #{{ $user->id }}

                            </div>

                        </div>


                        <div class="row">


                            {{-- First Name --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="form-label-custom">

                                        First Name

                                    </label>


                                    <input
                                        type="text"
                                        name="first_name"
                                        class="form-control-custom"
                                        value="{{ old('first_name', $user->first_name) }}"
                                        placeholder="Enter first name"
                                        required
                                    >


                                    @error('first_name')

                                        <div class="invalid-feedback-custom">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                            </div>


                            {{-- Last Name --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="form-label-custom">

                                        Last Name

                                    </label>


                                    <input
                                        type="text"
                                        name="last_name"
                                        class="form-control-custom"
                                        value="{{ old('last_name', $user->last_name) }}"
                                        placeholder="Enter last name"
                                        required
                                    >


                                    @error('last_name')

                                        <div class="invalid-feedback-custom">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                            </div>


                            {{-- Email --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="form-label-custom">

                                        Email Address

                                    </label>


                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control-custom"
                                        value="{{ $user->email }}"
                                        readonly
                                    >

                                    <span class="form-help-text">

                                        Email address cannot be changed.

                                    </span>

                                </div>

                            </div>


                            {{-- Phone --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="form-label-custom">

                                        Phone Number

                                    </label>


                                    <input
                                        type="text"
                                        name="phone"
                                        class="form-control-custom"
                                        value="{{ old('phone', $user->phone) }}"
                                        placeholder="Enter phone number"
                                        required
                                    >


                                    @error('phone')

                                        <div class="invalid-feedback-custom">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                            </div>


                            {{-- Driving License --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="form-label-custom">

                                        Driving License

                                    </label>


                                    <input
                                        type="file"
                                        name="driving_license"
                                        class="form-control-custom"
                                        accept=".jpg,.jpeg,.png,.pdf"
                                    >


                                    <span class="form-help-text">

                                        Accepted formats: JPG, JPEG, PNG, PDF.
                                        Maximum size: 5MB.

                                    </span>


                                    @error('driving_license')

                                        <div class="invalid-feedback-custom">

                                            {{ $message }}

                                        </div>

                                    @enderror


                                    {{-- Existing License --}}
                                    @if($user->driving_license)

                                        <div>

                                            <span class="license-status">

                                                <i class="fas fa-check-circle"></i>

                                                License Uploaded

                                            </span>


                                            <br>


                                            <a
                                                href="{{ asset('storage/' . $user->driving_license) }}"
                                                target="_blank"
                                                class="license-view-btn"
                                            >

                                                <i class="fas fa-eye"></i>

                                                View Current License

                                            </a>

                                        </div>

                                    @else

                                        <div>

                                            <span class="license-status not-uploaded">

                                                <i class="fas fa-exclamation-circle"></i>

                                                License Not Uploaded

                                            </span>

                                        </div>

                                    @endif

                                </div>

                            </div>


                            {{-- Member Since --}}
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="form-label-custom">

                                        Member Since

                                    </label>


                                    <div class="user-id-box">

                                        <i class="far fa-calendar-alt me-2"></i>

                                        {{ $user->created_at->format('d M Y') }}

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Actions --}}
                        <div class="profile-actions">

                            <button
                                type="submit"
                                class="btn-update"
                            >

                                <i class="fas fa-save me-2"></i>

                                Update Profile

                            </button>


                            <a
                                href="{{ url('/') }}"
                                class="btn-cancel"
                            >

                                <i class="fas fa-times me-2"></i>

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


@include('components.footer')