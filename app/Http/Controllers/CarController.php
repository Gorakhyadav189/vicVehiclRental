<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Maintenance;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'keyword' => ['nullable', 'string', 'max:100'],
            'vehicle_type' => ['nullable', 'in:car,bike'],
            'type' => ['nullable', 'in:car,bike'],
            'fuel_type' => ['nullable', 'in:petrol,diesel,electric,cng'],
            'transmission' => ['nullable', 'in:manual,automatic'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'seats' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:low_to_high,high_to_low,newest'],
            'pickup_date' => ['nullable', 'date', 'required_with:drop_date'],
            'drop_date' => [
                'nullable',
                'date',
                'after_or_equal:pickup_date',
                'required_with:pickup_date',
            ],
        ]);

        $query = Vehicle::query()
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->where('status', 'available');

        $keyword = trim($filters['keyword'] ?? '');

        if ($keyword !== '') {
            $query->where(function ($vehicles) use ($keyword): void {
                $vehicles
                    ->where('vehicle_name', 'like', '%' . $keyword . '%')
                    ->orWhere('brand', 'like', '%' . $keyword . '%')
                    ->orWhere('model', 'like', '%' . $keyword . '%');
            });
        }

        $vehicleType = $filters['vehicle_type'] ?? $filters['type'] ?? null;

        if ($vehicleType !== null) {
            $query->where('vehicle_type', $vehicleType);
        }

        foreach (['fuel_type', 'transmission', 'seats'] as $filter) {
            if (isset($filters[$filter])) {
                $query->where($filter, $filters[$filter]);
            }
        }

        if (isset($filters['min_price'])) {
            $query->where('price_per_day', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price_per_day', '<=', $filters['max_price']);
        }

        if (
            isset($filters['pickup_date']) &&
            isset($filters['drop_date'])
        ) {
            $pickupDate = $filters['pickup_date'];
            $dropDate = $filters['drop_date'];

            $query
                ->whereNotExists(function ($bookings) use (
                    $pickupDate,
                    $dropDate
                ): void {
                    $bookings
                        ->selectRaw('1')
                        ->from('bookings')
                        ->whereColumn('bookings.vehicle_id', 'vehicles.id')
                        ->whereIn('bookings.status', [
                            'pending',
                            'confirmed',
                            'active',
                        ])
                        ->where('bookings.pickup_date', '<', $dropDate)
                        ->where('bookings.drop_date', '>', $pickupDate);
                })
                ->whereNotExists(function ($maintenances) use (
                    $pickupDate,
                    $dropDate
                ): void {
                    $maintenances
                        ->selectRaw('1')
                        ->from('maintenances')
                        ->whereColumn('maintenances.vehicle_id', 'vehicles.id')
                        ->whereIn('maintenances.status', [
                            'scheduled',
                            'in_progress',
                        ])
                        ->whereDate('maintenances.start_date', '<=', $dropDate)
                        ->where(function ($dates) use ($pickupDate): void {
                            $dates
                                ->whereNull('maintenances.completion_date')
                                ->orWhereDate(
                                    'maintenances.completion_date',
                                    '>=',
                                    $pickupDate
                                );
                        });
                });
        }

        switch ($filters['sort'] ?? 'newest') {
            case 'low_to_high':
                $query->orderBy('price_per_day')->orderBy('id');
                break;
            case 'high_to_low':
                $query->orderByDesc('price_per_day')->orderByDesc('id');
                break;
            default:
                $query->latest()->orderByDesc('id');
                break;
        }

        $cars = $query->paginate(9)->withQueryString();

        $vehicleTypes = Vehicle::query()
            ->where('status', 'available')
            ->whereNotNull('vehicle_type')
            ->where('vehicle_type', '!=', '')
            ->distinct()
            ->orderBy('vehicle_type')
            ->pluck('vehicle_type');

        $transmissions = Vehicle::query()
            ->where('status', 'available')
            ->whereNotNull('transmission')
            ->where('transmission', '!=', '')
            ->distinct()
            ->orderBy('transmission')
            ->pluck('transmission');

        $fuelTypes = Vehicle::query()
            ->where('status', 'available')
            ->whereNotNull('fuel_type')
            ->where('fuel_type', '!=', '')
            ->distinct()
            ->orderBy('fuel_type')
            ->pluck('fuel_type');

        return view(
            'cars',
            compact(
                'cars',
                'vehicleTypes',
                'transmissions',
                'fuelTypes'
            )
        );
    }


    public function show($id)
    {
        $car = Vehicle::query()
            ->withAvg('approvedReviews', 'rating')
            ->with([
                'approvedReviews' => function ($reviews): void {
                    $reviews->with('user')->latest();
                },
            ])
            ->findOrFail($id);

        $eligibleBookings = collect();

        if (Auth::check()) {
            $eligibleBookings = Booking::query()
                ->where('user_id', Auth::id())
                ->where('vehicle_id', $car->id)
                ->where('status', 'completed')
                ->whereDoesntHave('review')
                ->latest('created_at')
                ->get(['id', 'booking_number']);
        }

        return view(
            'car-details',
            compact('car', 'eligibleBookings')
        );
    }

    public function unavailableDates($id): JsonResponse
    {
        $vehicle = Vehicle::findOrFail($id);
        $unavailableRanges = [];

        $bookings = Booking::query()
            ->where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['pending', 'confirmed', 'active'])
            ->orderBy('pickup_date')
            ->get(['pickup_date', 'drop_date']);

        foreach ($bookings as $booking) {
            $from = Carbon::parse($booking->pickup_date)->toDateString();
            $to = Carbon::parse($booking->drop_date)
                ->subDay()
                ->toDateString();

            if ($to >= $from) {
                $unavailableRanges[] = [
                    'from' => $from,
                    'to' => $to,
                    'kind' => 'booking',
                ];
            }
        }

        $maintenances = Maintenance::query()
            ->where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->orderBy('start_date')
            ->get(['start_date', 'completion_date']);

        foreach ($maintenances as $maintenance) {
            $unavailableRanges[] = [
                'from' => Carbon::parse($maintenance->start_date)->toDateString(),
                'to' => $maintenance->completion_date
                    ? Carbon::parse($maintenance->completion_date)->toDateString()
                    : null,
                'kind' => 'maintenance',
            ];
        }

        return response()->json([
            'unavailable_ranges' => $unavailableRanges,
        ]);
    }
}