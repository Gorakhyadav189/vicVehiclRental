<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use JsonException;
use RuntimeException;

class StripeWebhookController extends Controller
{
    private const SIGNATURE_TOLERANCE_SECONDS = 300;

    public function handle(Request $request): JsonResponse
    {
        $secret = config('services.stripe.webhook_secret');

        if (!is_string($secret) || $secret === '') {
            Log::error('Stripe webhook secret is not configured.');

            return response()->json([
                'message' => 'Webhook secret is not configured.',
            ], 500);
        }

        $payload = $request->getContent();

        if (!$this->hasValidSignature(
            $payload,
            $request->header('Stripe-Signature'),
            $secret
        )) {
            Log::warning('Stripe webhook signature verification failed.');

            return response()->json([
                'message' => 'Invalid Stripe signature.',
            ], 400);
        }

        try {
            $event = json_decode(
                $payload,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $exception) {
            Log::warning('Stripe webhook payload is invalid JSON.', [
                'exception' => $exception,
            ]);

            return response()->json([
                'message' => 'Invalid webhook payload.',
            ], 400);
        }

        if (
            !is_array($event) ||
            !is_string($event['id'] ?? null) ||
            !is_string($event['type'] ?? null) ||
            !is_array($event['data'] ?? null) ||
            !is_array($event['data']['object'] ?? null)
        ) {
            Log::warning('Stripe webhook payload has an invalid event shape.');

            return response()->json([
                'message' => 'Invalid webhook event.',
            ], 400);
        }

        $eventId = $event['id'];
        $eventType = $event['type'];
        $object = $event['data']['object'];

        Log::info('Stripe webhook received.', [
            'event_id' => $eventId,
            'event_type' => $eventType,
        ]);

        if ($eventType === 'checkout.session.completed') {
            $response = $this->handleCheckoutSessionCompleted(
                $object,
                $eventId
            );

            if ($response !== null) {
                return $response;
            }
        } elseif ($eventType === 'charge.refunded') {
            $this->handleChargeRefunded($object, $eventId);
        }

        return response()->json(['received' => true]);
    }

    private function hasValidSignature(
        string $payload,
        ?string $signatureHeader,
        string $secret
    ): bool {
        if ($signatureHeader === null || $signatureHeader === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $signatureHeader) as $part) {
            $components = explode('=', trim($part), 2);

            if (count($components) !== 2) {
                continue;
            }

            [$key, $value] = $components;

            if ($key === 't' && ctype_digit($value)) {
                $timestamp = $value;
            } elseif (
                $key === 'v1' &&
                preg_match('/^[a-f0-9]{64}$/i', $value) === 1
            ) {
                $signatures[] = $value;
            }
        }

        if (
            $timestamp === null ||
            $signatures === [] ||
            abs(time() - (int) $timestamp) > self::SIGNATURE_TOLERANCE_SECONDS
        ) {
            return false;
        }

        $expectedSignature = hash_hmac(
            'sha256',
            $timestamp . '.' . $payload,
            $secret
        );

        foreach ($signatures as $signature) {
            if (hash_equals($expectedSignature, $signature)) {
                return true;
            }
        }

        return false;
    }

    private function handleCheckoutSessionCompleted(
        array $session,
        string $eventId
    ): ?JsonResponse {
        $sessionId = $session['id'] ?? null;

        if (!is_string($sessionId) || $sessionId === '') {
            Log::warning('Stripe Checkout event has no session ID.', [
                'event_id' => $eventId,
            ]);

            return response()->json([
                'message' => 'Checkout session ID is missing.',
            ], 400);
        }

        if (($session['payment_status'] ?? null) !== 'paid') {
            Log::info('Stripe Checkout session is not paid; ignoring event.', [
                'event_id' => $eventId,
                'session_id' => $sessionId,
            ]);

            return null;
        }

        $paymentIntent = $session['payment_intent'] ?? null;
        $paymentIntentId = is_array($paymentIntent)
            ? ($paymentIntent['id'] ?? null)
            : $paymentIntent;

        if (!is_string($paymentIntentId)) {
            $paymentIntentId = null;
        }

        $outcome = DB::transaction(function () use (
            $sessionId,
            $paymentIntentId
        ): string {
            $booking = Booking::query()
                ->where('stripe_session_id', $sessionId)
                ->lockForUpdate()
                ->first();

            if ($booking === null) {
                return 'missing';
            }

            if (in_array($booking->payment_status, ['paid', 'refunded'], true)) {
                return 'already_processed';
            }

            $booking->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'stripe_payment_intent_id' => $paymentIntentId,
                'paid_at' => now(),
            ]);

            $booking->load('customer');

            if ($booking->customer === null) {
                throw new RuntimeException(
                    'Stripe payment booking has no customer to notify.'
                );
            }

            Mail::to($booking->customer->email)
                ->queue(new BookingConfirmationMail($booking));

            return 'processed';
        });

        if ($outcome === 'missing') {
            Log::error('Stripe Checkout session has no matching booking.', [
                'event_id' => $eventId,
                'session_id' => $sessionId,
            ]);

            return response()->json([
                'message' => 'Booking not found for Checkout session.',
            ], 500);
        }

        Log::info('Stripe Checkout session event processed.', [
            'event_id' => $eventId,
            'session_id' => $sessionId,
            'outcome' => $outcome,
        ]);

        return null;
    }

    private function handleChargeRefunded(array $charge, string $eventId): void
    {
        $paymentIntent = $charge['payment_intent'] ?? null;
        $paymentIntentId = is_array($paymentIntent)
            ? ($paymentIntent['id'] ?? null)
            : $paymentIntent;

        if (!is_string($paymentIntentId) || $paymentIntentId === '') {
            Log::warning('Stripe refund event has no payment intent ID.', [
                'event_id' => $eventId,
            ]);

            return;
        }

        $outcome = DB::transaction(function () use ($charge, $paymentIntentId): string {
            $booking = Booking::query()
                ->where('stripe_payment_intent_id', $paymentIntentId)
                ->lockForUpdate()
                ->first();

            if ($booking === null) {
                return 'missing';
            }

            if ($booking->payment_status === 'refunded') {
                return 'already_refunded';
            }

            $refunds = $charge['refunds']['data'] ?? [];
            $refundId = is_array($refunds)
                ? ($refunds[0]['id'] ?? null)
                : null;
            $amountRefunded = $charge['amount_refunded'] ?? null;

            $booking->update([
                'payment_status' => 'refunded',
                'status' => 'cancelled',
                'stripe_refund_id' => $refundId,
                'refund_amount' => is_numeric($amountRefunded)
                    ? ((int) $amountRefunded) / 100
                    : $booking->total_amount,
                'refunded_at' => now(),
            ]);

            return 'processed';
        });

        if ($outcome === 'missing') {
            Log::warning('Stripe refund event has no matching booking.', [
                'event_id' => $eventId,
                'payment_intent_id' => $paymentIntentId,
            ]);
        } else {
            Log::info('Stripe refund event processed.', [
                'event_id' => $eventId,
                'payment_intent_id' => $paymentIntentId,
                'outcome' => $outcome,
            ]);
        }
    }
}
