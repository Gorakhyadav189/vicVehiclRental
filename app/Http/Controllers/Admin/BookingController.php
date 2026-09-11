<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;

class BookingController extends Controller
{
    /**
     * Display all bookings.
     */
    public function index()
    {
        $bookings = Booking::with([
            'customer',
            'vehicle'
        ])
        ->latest()
        ->paginate(10);

        $pendingBookings = Booking::where('status', 'pending')->count();

        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        $completedBookings = Booking::where('status', 'completed')->count();

        return view('admin.bookings.index', compact(
            'bookings',
            'pendingBookings',
            'confirmedBookings',
            'completedBookings'
        ));
    }


    /**
     * Show create booking form.
     */
 public function create()
{
    $customers = User::orderBy('first_name')->get();

    $vehicles = Vehicle::where('status', 'available')
        ->orderBy('vehicle_name')
        ->get();

    return view('admin.bookings.create', compact(
        'customers',
        'vehicles'
    ));
}

    /**
     * Store new booking.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'pickup_location' => 'required|string|max:255',
            'drop_location' => 'nullable|string|max:255',
            'pickup_date' => 'required|date',
            'drop_date' => 'required|date|after_or_equal:pickup_date',
            'price_per_day' => 'required|numeric|min:0',
            'total_days' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:pending,paid,partial,refunded',
            'status' => 'required|in:pending,confirmed,active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        Booking::create([

            'booking_number' => 'BK-' . strtoupper(uniqid()),

            'user_id' => $request->user_id,

            'vehicle_id' => $request->vehicle_id,

            'pickup_location' => $request->pickup_location,

            'drop_location' => $request->drop_location,

            'pickup_date' => $request->pickup_date,

            'drop_date' => $request->drop_date,

            'price_per_day' => $request->price_per_day,

            'total_days' => $request->total_days,

            'total_amount' => $request->total_amount,

            'payment_status' => $request->payment_status,

            'status' => $request->status,

            'notes' => $request->notes,

        ]);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking created successfully.');
    }


    /**
     * Display single booking.
     */
    public function show(Booking $booking)
    {
        $booking->load([
            'customer',
            'vehicle'
        ]);

        return view(
            'admin.bookings.show',
            compact('booking')
        );
    }


    /**
     * Show edit booking form.
     */
public function edit(Booking $booking)
{
    $customers = User::orderBy('first_name', 'asc')->get();

    $vehicles = Vehicle::where('status', 'available')
        ->orWhere('id', $booking->vehicle_id)
        ->orderBy('vehicle_name', 'asc')
        ->get();

    return view('admin.bookings.edit', compact(
        'booking',
        'customers',
        'vehicles'
    ));
}


    /**
     * Update booking.
     */
    public function update(
        Request $request,
        Booking $booking
    ) {

        $request->validate([

            'user_id' => 'required|exists:users,id',

            'vehicle_id' => 'required|exists:vehicles,id',

            'pickup_location' => 'required|string|max:255',

            'drop_location' => 'nullable|string|max:255',

            'pickup_date' => 'required|date',

            'drop_date' => 'required|date|after_or_equal:pickup_date',

            'price_per_day' => 'required|numeric|min:0',

            'total_days' => 'required|integer|min:1',

            'total_amount' => 'required|numeric|min:0',

            'payment_status' =>
                'required|in:pending,paid,partial,refunded',

            'status' =>
                'required|in:pending,confirmed,active,completed,cancelled',

            'notes' => 'nullable|string',

        ]);


        $booking->update([

            'user_id' => $request->user_id,

            'vehicle_id' => $request->vehicle_id,

            'pickup_location' => $request->pickup_location,

            'drop_location' => $request->drop_location,

            'pickup_date' => $request->pickup_date,

            'drop_date' => $request->drop_date,

            'price_per_day' => $request->price_per_day,

            'total_days' => $request->total_days,

            'total_amount' => $request->total_amount,

            'payment_status' => $request->payment_status,

            'status' => $request->status,

            'notes' => $request->notes,

        ]);


        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking updated successfully.');
    }


    /**
     * Delete booking.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }
}