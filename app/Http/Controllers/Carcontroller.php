<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::where('status', 'available');


        // Vehicle Type
        if ($request->filled('type')) {

            $query->where(
                'vehicle_type',
                $request->type
            );

        }


        // Transmission
        if ($request->filled('transmission')) {

            $query->where(
                'transmission',
                $request->transmission
            );

        }


        // Fuel Type
        if ($request->filled('fuel_type')) {

            $query->where(
                'fuel_type',
                $request->fuel_type
            );

        }


        // Sorting
        if ($request->sort === 'low_to_high') {

            $query->orderBy(
                'price_per_day',
                'asc'
            );

        } elseif ($request->sort === 'high_to_low') {

            $query->orderBy(
                'price_per_day',
                'desc'
            );

        } else {

            $query->latest();

        }


        // Vehicles
        $cars = $query
            ->paginate(9)
            ->withQueryString();


        // Dynamic vehicle types
        $vehicleTypes = Vehicle::where(
                'status',
                'available'
            )
            ->whereNotNull('vehicle_type')
            ->where('vehicle_type', '!=', '')
            ->distinct()
            ->orderBy('vehicle_type')
            ->pluck('vehicle_type');


        // Dynamic transmissions
        $transmissions = Vehicle::where(
                'status',
                'available'
            )
            ->whereNotNull('transmission')
            ->where('transmission', '!=', '')
            ->distinct()
            ->orderBy('transmission')
            ->pluck('transmission');


        // Dynamic fuel types
        $fuelTypes = Vehicle::where(
                'status',
                'available'
            )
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
        $car = Vehicle::findOrFail($id);

        return view(
            'car-details',
            compact('car')
        );
    }
}