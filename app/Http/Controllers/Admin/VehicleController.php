<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display all vehicles.
     */
    public function index()
    {
        $vehicles = Vehicle::latest()->paginate(10);

        return view('admin.vehicles.index', compact('vehicles'));
    }


    /**
     * Show create vehicle form.
     */
    public function create()
    {
        return view('admin.vehicles.create');
    }


    /**
     * Store new vehicle.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_name'   => 'required|string|max:255',
            'brand'          => 'required|string|max:100',
            'model'          => 'required|string|max:100',
            'vehicle_number' => 'required|string|max:50|unique:vehicles,vehicle_number',
            'vehicle_type'   => 'required|in:car,bike',
            'fuel_type'      => 'required|in:petrol,diesel,electric,cng',
            'transmission'   => 'nullable|in:manual,automatic',
            'seats'          => 'nullable|integer|min:1',
            'price_per_day'  => 'required|numeric|min:0',
            'price_per_hour' => 'nullable|numeric|min:0',
            'status'         => 'required|in:available,rented,maintenance,unavailable',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description'    => 'nullable|string',
        ]);


        $data = $request->except('image');


        /*
        |--------------------------------------------------------------------------
        | Vehicle Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();

            $request->file('image')->move(
                public_path('images/vehicles'),
                $imageName
            );

            $data['image'] = $imageName;
        }


        Vehicle::create($data);


        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Vehicle added successfully.');
    }


    /**
     * Display single vehicle.
     */
    public function show(Vehicle $vehicle)
    {
        return view('admin.vehicles.show', compact('vehicle'));
    }


    /**
     * Show edit form.
     */
    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }


    /**
     * Update vehicle.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'vehicle_name'   => 'required|string|max:255',
            'brand'          => 'required|string|max:100',
            'model'          => 'required|string|max:100',
            'vehicle_number' => 'required|string|max:50|unique:vehicles,vehicle_number,' . $vehicle->id,
            'vehicle_type'   => 'required|in:car,bike',
            'fuel_type'      => 'required|in:petrol,diesel,electric,cng',
            'transmission'   => 'nullable|in:manual,automatic',
            'seats'          => 'nullable|integer|min:1',
            'price_per_day'  => 'required|numeric|min:0',
            'price_per_hour' => 'nullable|numeric|min:0',
            'status'         => 'required|in:available,rented,maintenance,unavailable',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description'    => 'nullable|string',
        ]);


        $data = $request->except('image');


        if ($request->hasFile('image')) {

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();

            $request->file('image')->move(
                public_path('images/vehicles'),
                $imageName
            );

            $data['image'] = $imageName;
        }


        $vehicle->update($data);


        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }


    /**
     * Delete vehicle.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }
}