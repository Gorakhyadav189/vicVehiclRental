<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $created = DB::transaction(function () use ($validated, $vehicle): bool {
            $booking = Booking::query()
                ->whereKey($validated['booking_id'])
                ->where('user_id', Auth::id())
                ->where('vehicle_id', $vehicle->id)
                ->where('status', 'completed')
                ->lockForUpdate()
                ->first();

            abort_if($booking === null, 403);

            if ($booking->review()->exists()) {
                return false;
            }

            Review::query()->create([
                'user_id' => Auth::id(),
                'vehicle_id' => $vehicle->id,
                'booking_id' => $booking->id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'status' => 'pending',
            ]);

            return true;
        });

        if (!$created) {
            return back()
                ->withInput()
                ->withErrors([
                    'booking_id' => 'A review has already been submitted for this booking.',
                ]);
        }

        return back()->with(
            'review_success',
            'Review submitted. It will appear after admin approval.'
        );
    }
}
