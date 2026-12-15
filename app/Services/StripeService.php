<?php

namespace App\Services;

class StripeService
{
    /**
     * Create Stripe Checkout Session
     */
    public function createCheckoutSession($booking)
    {
        $secretKey = config('services.stripe.secret');

        // Check Stripe secret key
        if (empty($secretKey)) {
            throw new \Exception(
                'STRIPE_SECRET_KEY is missing from .env file.'
            );
        }

        // Make sure vehicle is loaded
        $booking->loadMissing('vehicle');

        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL =>
                'https://api.stripe.com/v1/checkout/sessions',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 30,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => http_build_query([

                /*
                |--------------------------------------------------------------------------
                | Checkout Mode
                |--------------------------------------------------------------------------
                */

                'mode' => 'payment',


                /*
                |--------------------------------------------------------------------------
                | Success URL
                |--------------------------------------------------------------------------
                */

                'success_url' =>
                    url('/payment/success') .
                    '?session_id={CHECKOUT_SESSION_ID}',


                /*
                |--------------------------------------------------------------------------
                | Cancel URL
                |--------------------------------------------------------------------------
                */

                'cancel_url' =>
                    url('/payment/cancel'),


                /*
                |--------------------------------------------------------------------------
                | Booking Metadata
                |--------------------------------------------------------------------------
                */

                'metadata[booking_id]' =>
                    $booking->id,


                /*
                |--------------------------------------------------------------------------
                | User Metadata
                |--------------------------------------------------------------------------
                */

                'metadata[user_id]' =>
                    $booking->user_id,


                /*
                |--------------------------------------------------------------------------
                | Currency
                |--------------------------------------------------------------------------
                */

                'line_items[0][price_data][currency]' =>
                    'inr',


                /*
                |--------------------------------------------------------------------------
                | Vehicle Name
                |--------------------------------------------------------------------------
                */

                'line_items[0][price_data][product_data][name]' =>
                    ($booking->vehicle->vehicle_name ?? 'Vehicle') .
                    ' Rental',


                /*
                |--------------------------------------------------------------------------
                | Price
                |--------------------------------------------------------------------------
                |
                | Stripe expects amount in paise.
                |
                */

                'line_items[0][price_data][unit_amount]' =>
                    (int) round(
                        $booking->total_amount * 100
                    ),


                /*
                |--------------------------------------------------------------------------
                | Quantity
                |--------------------------------------------------------------------------
                */

                'line_items[0][quantity]' =>
                    1,

            ]),


            /*
            |--------------------------------------------------------------------------
            | Headers
            |--------------------------------------------------------------------------
            |
            | IMPORTANT:
            | There MUST be a space after "Bearer".
            |
            */

            CURLOPT_HTTPHEADER => array(

                'Content-Type: application/x-www-form-urlencoded',

                'Authorization: Bearer ' . $secretKey,

            ),

        ));


        /*
        |--------------------------------------------------------------------------
        | Execute Request
        |--------------------------------------------------------------------------
        */

        $response = curl_exec($curl);


        /*
        |--------------------------------------------------------------------------
        | cURL Error
        |--------------------------------------------------------------------------
        */

        if (curl_errno($curl)) {

            $error = curl_error($curl);

            curl_close($curl);

            throw new \Exception($error);
        }


        /*
        |--------------------------------------------------------------------------
        | HTTP Status
        |--------------------------------------------------------------------------
        */

        $httpCode = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );


        curl_close($curl);


        /*
        |--------------------------------------------------------------------------
        | Decode Stripe Response
        |--------------------------------------------------------------------------
        */

        $result = json_decode(
            $response,
            true
        );


        /*
        |--------------------------------------------------------------------------
        | Stripe API Error
        |--------------------------------------------------------------------------
        */

        if ($httpCode >= 400) {

            throw new \Exception(
                $result['error']['message']
                ?? 'Stripe Checkout Session creation failed.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Return Stripe Response
        |--------------------------------------------------------------------------
        */

        return $result;
    }


    /**
     * Retrieve Stripe Checkout Session
     */
    public function retrieveCheckoutSession($sessionId)
    {
        $secretKey = config('services.stripe.secret');

        // Check Stripe secret key
        if (empty($secretKey)) {

            throw new \Exception(
                'STRIPE_SECRET_KEY is missing from .env file.'
            );
        }


        // Check session ID
        if (empty($sessionId)) {

            throw new \Exception(
                'Stripe session ID is missing.'
            );
        }


        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL =>
                'https://api.stripe.com/v1/checkout/sessions/' .
                urlencode($sessionId) .
                '?expand[]=payment_intent',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 30,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'GET',


            /*
            |--------------------------------------------------------------------------
            | Headers
            |--------------------------------------------------------------------------
            */

            CURLOPT_HTTPHEADER => array(

                'Authorization: Bearer ' . $secretKey,

            ),

        ));


        /*
        |--------------------------------------------------------------------------
        | Execute Request
        |--------------------------------------------------------------------------
        */

        $response = curl_exec($curl);


        /*
        |--------------------------------------------------------------------------
        | cURL Error
        |--------------------------------------------------------------------------
        */

        if (curl_errno($curl)) {

            $error = curl_error($curl);

            curl_close($curl);

            throw new \Exception($error);
        }


        /*
        |--------------------------------------------------------------------------
        | HTTP Status
        |--------------------------------------------------------------------------
        */

        $httpCode = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );


        curl_close($curl);


        /*
        |--------------------------------------------------------------------------
        | Decode Response
        |--------------------------------------------------------------------------
        */

        $result = json_decode(
            $response,
            true
        );


        /*
        |--------------------------------------------------------------------------
        | Stripe API Error
        |--------------------------------------------------------------------------
        */

        if ($httpCode >= 400) {

            throw new \Exception(
                $result['error']['message']
                ?? 'Unable to retrieve Stripe Checkout Session.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Return Response
        |--------------------------------------------------------------------------
        */

        return $result;
    }
    /**
     * Create Stripe Refund
     */
    public function createRefund($paymentIntentId, $amount = null)
    {
        $secretKey = config('services.stripe.secret');

        if (!$secretKey) {
            throw new \Exception(
                'STRIPE_SECRET_KEY is missing from .env file.'
            );
        }

        $postData = [];

        /*
        |--------------------------------------------------------------------------
        | Payment Intent
        |--------------------------------------------------------------------------
        */

        $postData['payment_intent'] = $paymentIntentId;


        /*
        |--------------------------------------------------------------------------
        | Refund Amount
        |--------------------------------------------------------------------------
        |
        | Amount must be in paise.
        | If null, Stripe refunds the full payment.
        |
        */

        if ($amount !== null) {

            $postData['amount'] =
                (int) round($amount * 100);

        }


        $curl = curl_init();

        curl_setopt_array($curl, [

            CURLOPT_URL =>
                'https://api.stripe.com/v1/refunds',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 30,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION =>
                CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS =>
                http_build_query($postData),

            CURLOPT_HTTPHEADER => array(

                'Content-Type: application/x-www-form-urlencoded',

                'Authorization: Bearer ' . $secretKey,

            ),

        ]);


        $response = curl_exec($curl);


        if (curl_errno($curl)) {

            $error = curl_error($curl);

            curl_close($curl);

            throw new \Exception($error);
        }


        $httpCode = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );


        curl_close($curl);


        $result = json_decode(
            $response,
            true
        );


        if ($httpCode >= 400) {

            throw new \Exception(
                $result['error']['message']
                ?? 'Stripe refund failed.'
            );
        }


        return $result;
    }
}