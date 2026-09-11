@include('components.header')

<style>
    .payment-cancel-page {
        min-height: 600px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f7f7f7;
    }

    .cancel-card {
        background: white;
        max-width: 550px;
        width: 100%;
        padding: 50px;
        text-align: center;
        border-radius: 20px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    }

    .cancel-card h1 {
        color: #d9534f;
        margin-bottom: 15px;
    }

    .cancel-card p {
        color: #666;
    }

    .back-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 14px 30px;
        background: #333;
        color: white;
        text-decoration: none;
        border-radius: 8px;
    }
</style>


<div class="payment-cancel-page">

    <div class="cancel-card">

        <h1>
            Payment Cancelled
        </h1>

        <p>
            Your payment was cancelled.
        </p>

        <p>
            You can return to the vehicle and try again.
        </p>

        <a
            href="{{ url('/cars') }}"
            class="back-btn"
        >
            Back to Cars
        </a>

    </div>

</div>


@include('components.footer')