@include('components.header')

<style>
    .payment-success-page {
        min-height: 600px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f7f7f7;
        padding: 60px 20px;
    }

    .success-card {
        width: 100%;
        max-width: 600px;
        background: #ffffff;
        padding: 50px;
        text-align: center;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    }

    .success-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        border-radius: 50%;
        background: #e8f8ee;
        color: #20a35a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: bold;
    }

    .success-card h1 {
        margin-bottom: 15px;
        font-size: 32px;
    }

    .success-card p {
        color: #666;
        margin-bottom: 10px;
    }

    .home-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 14px 30px;
        background: #ff4b27;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
    }
</style>


<div class="payment-success-page">

    <div class="success-card">

        <div class="success-icon">
            ✓
        </div>

        <h1>
            Payment Successful!
        </h1>

        <p>
            Your payment has been successfully completed.
        </p>

        @if(request('session_id'))

            <p>
                <strong>Payment Session:</strong>
            </p>

            <p style="font-size: 13px; word-break: break-all;">
                {{ request('session_id') }}
            </p>

        @endif

        <a
            href="{{ url('/') }}"
            class="home-btn"
        >
            Back to Home
        </a>

    </div>

</div>


@include('components.footer')