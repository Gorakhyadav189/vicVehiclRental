```blade
{{-- resources/views/emails/booking-confirmation.blade.php --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge"
    >

    <title>
        Booking Confirmation
    </title>
</head>


<body
    style="
        margin:0;
        padding:0;
        background:#f4f6f9;
        font-family:Arial, Helvetica, sans-serif;
        color:#172033;
    "
>

<table
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="
        width:100%;
        background:#f4f6f9;
        margin:0;
        padding:30px 15px;
    "
>

<tr>

<td align="center">


    <!-- =====================================================
         MAIN EMAIL CONTAINER
    ====================================================== -->

    <table
        width="600"
        cellpadding="0"
        cellspacing="0"
        border="0"
        style="
            width:100%;
            max-width:600px;
            background:#ffffff;
            border-radius:14px;
            overflow:hidden;
            box-shadow:0 4px 20px rgba(0,0,0,0.06);
        "
    >


        <!-- =================================================
             HEADER
        ================================================== -->

        <tr>

            <td
                style="
                    background:#172033;
                    padding:28px 35px;
                    text-align:center;
                "
            >

                <div
                    style="
                        color:#ffffff;
                        font-size:24px;
                        font-weight:700;
                        letter-spacing:0.3px;
                    "
                >
                    Vehicle Rental
                </div>

                <div
                    style="
                        margin-top:6px;
                        color:#bfc7d8;
                        font-size:13px;
                    "
                >
                    Your journey starts here
                </div>

            </td>

        </tr>


        <!-- =================================================
             SUCCESS MESSAGE
        ================================================== -->

        <tr>

            <td
                style="
                    padding:35px 35px 20px;
                    text-align:center;
                "
            >

                <div
                    style="
                        width:58px;
                        height:58px;
                        margin:0 auto 18px;
                        border-radius:50%;
                        background:#ecfdf3;
                        color:#15803d;
                        font-size:28px;
                        line-height:58px;
                        text-align:center;
                    "
                >
                    ✓
                </div>


                <h1
                    style="
                        margin:0;
                        color:#172033;
                        font-size:25px;
                        line-height:1.3;
                    "
                >
                    Booking Confirmed!
                </h1>


                <p
                    style="
                        margin:10px 0 0;
                        color:#6b7280;
                        font-size:14px;
                        line-height:1.6;
                    "
                >
                    Thank you for choosing Vehicle Rental.
                    Your payment has been successfully received
                    and your booking is confirmed.
                </p>

            </td>

        </tr>


        <!-- =================================================
             BOOKING NUMBER
        ================================================== -->

        <tr>

            <td
                style="
                    padding:5px 35px 25px;
                "
            >

                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                        background:#f7f8fc;
                        border:1px solid #e8ebf1;
                        border-radius:10px;
                    "
                >

                    <tr>

                        <td
                            style="
                                padding:18px;
                                text-align:center;
                            "
                        >

                            <div
                                style="
                                    color:#6b7280;
                                    font-size:11px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    letter-spacing:0.5px;
                                "
                            >
                                Booking Number
                            </div>


                            <div
                                style="
                                    margin-top:7px;
                                    color:#172033;
                                    font-size:20px;
                                    font-weight:bold;
                                "
                            >
                                {{ $booking->booking_number }}
                            </div>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>


        <!-- =================================================
             CUSTOMER GREETING
        ================================================== -->

        <tr>

            <td
                style="
                    padding:0 35px 25px;
                "
            >

                <p
                    style="
                        margin:0;
                        color:#374151;
                        font-size:15px;
                        line-height:1.7;
                    "
                >

                    Hello

                    <strong>
                        {{ $booking->customer->first_name ?? 'Customer' }}
                    </strong>,

                    <br><br>

                    Your vehicle rental has been successfully confirmed.
                    Below are your booking details for your records.

                </p>

            </td>

        </tr>


        <!-- =================================================
             VEHICLE DETAILS
        ================================================== -->

        <tr>

            <td
                style="
                    padding:0 35px 10px;
                "
            >

                <h2
                    style="
                        margin:0 0 15px;
                        color:#172033;
                        font-size:17px;
                    "
                >
                    Vehicle Details
                </h2>


                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                        border:1px solid #e8ebf1;
                        border-radius:10px;
                    "
                >

                    <tr>

                        <td
                            style="
                                padding:16px;
                                border-bottom:1px solid #edf0f4;
                            "
                        >

                            <span
                                style="
                                    color:#6b7280;
                                    font-size:13px;
                                "
                            >
                                Vehicle
                            </span>

                            <br>

                            <strong
                                style="
                                    display:inline-block;
                                    margin-top:5px;
                                    color:#172033;
                                    font-size:15px;
                                "
                            >
                                {{ $booking->vehicle->vehicle_name ?? 'Vehicle' }}
                            </strong>

                        </td>

                    </tr>


                    <tr>

                        <td
                            style="
                                padding:16px;
                            "
                        >

                            <span
                                style="
                                    color:#6b7280;
                                    font-size:13px;
                                "
                            >
                                Rental Duration
                            </span>

                            <br>

                            <strong
                                style="
                                    display:inline-block;
                                    margin-top:5px;
                                    color:#172033;
                                    font-size:15px;
                                "
                            >
                                {{ $booking->total_days }}
                                {{ $booking->total_days == 1 ? 'Day' : 'Days' }}
                            </strong>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>


        <!-- =================================================
             PICKUP / DROP DETAILS
        ================================================== -->

        <tr>

            <td
                style="
                    padding:25px 35px 10px;
                "
            >

                <h2
                    style="
                        margin:0 0 15px;
                        color:#172033;
                        font-size:17px;
                    "
                >
                    Rental Details
                </h2>


                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                >

                    <tr>

                        <td
                            width="50%"
                            valign="top"
                            style="
                                padding:15px;
                                background:#f8f9fc;
                                border:1px solid #edf0f4;
                            "
                        >

                            <div
                                style="
                                    color:#6b7280;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                "
                            >
                                Pickup
                            </div>

                            <div
                                style="
                                    margin-top:7px;
                                    color:#172033;
                                    font-size:14px;
                                    font-weight:bold;
                                "
                            >
                                {{ $booking->pickup_location }}
                            </div>

                            <div
                                style="
                                    margin-top:5px;
                                    color:#6b7280;
                                    font-size:12px;
                                "
                            >
                                {{ $booking->pickup_date?->format('d M Y') }}
                            </div>

                        </td>


                        <td width="15">
                            &nbsp;
                        </td>


                        <td
                            width="50%"
                            valign="top"
                            style="
                                padding:15px;
                                background:#f8f9fc;
                                border:1px solid #edf0f4;
                            "
                        >

                            <div
                                style="
                                    color:#6b7280;
                                    font-size:12px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                "
                            >
                                Drop-off
                            </div>

                            <div
                                style="
                                    margin-top:7px;
                                    color:#172033;
                                    font-size:14px;
                                    font-weight:bold;
                                "
                            >
                                {{ $booking->drop_location }}
                            </div>

                            <div
                                style="
                                    margin-top:5px;
                                    color:#6b7280;
                                    font-size:12px;
                                "
                            >
                                {{ $booking->drop_date?->format('d M Y') }}
                            </div>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>


        <!-- =================================================
             PAYMENT SUMMARY
        ================================================== -->

        <tr>

            <td
                style="
                    padding:25px 35px 10px;
                "
            >

                <h2
                    style="
                        margin:0 0 15px;
                        color:#172033;
                        font-size:17px;
                    "
                >
                    Payment Summary
                </h2>


                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                        border:1px solid #e8ebf1;
                    "
                >

                    <tr>

                        <td
                            style="
                                padding:12px 15px;
                                color:#6b7280;
                                font-size:13px;
                            "
                        >
                            Price Per Day
                        </td>

                        <td
                            align="right"
                            style="
                                padding:12px 15px;
                                color:#172033;
                                font-size:13px;
                                font-weight:bold;
                            "
                        >
                            ₹{{ number_format($booking->price_per_day, 2) }}
                        </td>

                    </tr>


                    <tr>

                        <td
                            style="
                                padding:12px 15px;
                                color:#6b7280;
                                font-size:13px;
                            "
                        >
                            Rental Days
                        </td>

                        <td
                            align="right"
                            style="
                                padding:12px 15px;
                                color:#172033;
                                font-size:13px;
                                font-weight:bold;
                            "
                        >
                            {{ $booking->total_days }}
                        </td>

                    </tr>


                    <tr>

                        <td
                            style="
                                padding:16px 15px;
                                border-top:1px solid #e8ebf1;
                                color:#172033;
                                font-size:15px;
                                font-weight:bold;
                            "
                        >
                            Total Paid
                        </td>

                        <td
                            align="right"
                            style="
                                padding:16px 15px;
                                border-top:1px solid #e8ebf1;
                                color:#15803d;
                                font-size:20px;
                                font-weight:bold;
                            "
                        >
                            ₹{{ number_format($booking->total_amount, 2) }}
                        </td>

                    </tr>

                </table>

            </td>

        </tr>


        <!-- =================================================
             PAYMENT STATUS
        ================================================== -->

        <tr>

            <td
                style="
                    padding:20px 35px 10px;
                "
            >

                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                        background:#ecfdf3;
                        border:1px solid #bbf7d0;
                        border-radius:10px;
                    "
                >

                    <tr>

                        <td
                            style="
                                padding:16px;
                            "
                        >

                            <strong
                                style="
                                    color:#15803d;
                                    font-size:14px;
                                "
                            >
                                ✓ Payment Successful
                            </strong>

                            <div
                                style="
                                    margin-top:5px;
                                    color:#166534;
                                    font-size:12px;
                                "
                            >
                                Your payment has been successfully verified.
                            </div>

                        </td>

                    </tr>

                </table>

            </td>

        </tr>


        <!-- =================================================
             INVOICE
        ================================================== -->

        @if($booking->invoice_number)

            <tr>

                <td
                    style="
                        padding:20px 35px;
                    "
                >

                    <table
                        width="100%"
                        cellpadding="0"
                        cellspacing="0"
                        border="0"
                        style="
                            background:#f8f9fc;
                            border:1px solid #e8ebf1;
                            border-radius:10px;
                        "
                    >

                        <tr>

                            <td
                                style="
                                    padding:15px;
                                "
                            >

                                <span
                                    style="
                                        color:#6b7280;
                                        font-size:12px;
                                    "
                                >
                                    Invoice Number
                                </span>

                                <br>

                                <strong
                                    style="
                                        display:inline-block;
                                        margin-top:5px;
                                        color:#172033;
                                        font-size:14px;
                                    "
                                >
                                    {{ $booking->invoice_number }}
                                </strong>

                            </td>


                            <td
                                align="right"
                                style="
                                    padding:15px;
                                "
                            >

                                @if($booking->invoice_generated_at)

                                    <span
                                        style="
                                            color:#6b7280;
                                            font-size:12px;
                                        "
                                    >
                                        Generated
                                    </span>

                                    <br>

                                    <strong
                                        style="
                                            display:inline-block;
                                            margin-top:5px;
                                            color:#172033;
                                            font-size:13px;
                                        "
                                    >
                                        {{ $booking->invoice_generated_at->format('d M Y') }}
                                    </strong>

                                @endif

                            </td>

                        </tr>

                    </table>

                </td>

            </tr>

        @endif


        <!-- =================================================
             FOOTER MESSAGE
        ================================================== -->

        <tr>

            <td
                style="
                    padding:15px 35px 30px;
                "
            >

                <p
                    style="
                        margin:0;
                        color:#6b7280;
                        font-size:13px;
                        line-height:1.7;
                    "
                >

                    Please keep this email for your records.
                    If you have any questions regarding your booking
                    or payment, please contact our support team.

                </p>

            </td>

        </tr>


        <!-- =================================================
             FOOTER
        ================================================== -->

        <tr>

            <td
                style="
                    padding:25px 35px;
                    background:#172033;
                    text-align:center;
                "
            >

                <div
                    style="
                        color:#ffffff;
                        font-size:16px;
                        font-weight:bold;
                    "
                >
                    Vehicle Rental
                </div>


                <div
                    style="
                        margin-top:8px;
                        color:#aeb7c8;
                        font-size:12px;
                        line-height:1.6;
                    "
                >
                    Thank you for choosing us for your journey.
                </div>


                <div
                    style="
                        margin-top:15px;
                        color:#7f8ba0;
                        font-size:11px;
                    "
                >
                    © {{ date('Y') }} Vehicle Rental.
                    All rights reserved.
                </div>

            </td>

        </tr>


    </table>

</td>

</tr>

</table>

</body>

</html>
```
