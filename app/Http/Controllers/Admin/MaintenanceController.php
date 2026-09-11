<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Maintenance;
use App\Models\Vehicle;
use Illuminate\Http\Request;


class MaintenanceController extends Controller
{
    /**
     * Display maintenance records.
     */
  public function index()
    {
        $maintenances = Maintenance::with('vehicle')
            ->latest()
            ->paginate(10);

        $totalMaintenance = Maintenance::count();

        $pendingMaintenance = Maintenance::where(
            'status',
            'pending'
        )->count();

        $inProgressMaintenance = Maintenance::where(
            'status',
            'in_progress'
        )->count();

        $completedMaintenance = Maintenance::where(
            'status',
            'completed'
        )->count();

        $totalCost = Maintenance::sum('cost');

        return view('admin.maintenances.index', compact(
            'maintenances',
            'totalMaintenance',
            'pendingMaintenance',
            'inProgressMaintenance',
            'completedMaintenance',
            'totalCost'
        ));
    }

    /**
     * Show create maintenance form.
     */
public function create()
{
    $vehicles = Vehicle::orderBy('vehicle_name')->get();

    return view('admin.maintenances.create', compact('vehicles'));
}

    /**
     * Store maintenance record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'vehicle_id' => [
                'required',
                'exists:vehicles,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'maintenance_type' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'cost' => [
                'required',
                'numeric',
                'min:0'
            ],

            'status' => [
                'required',
                'in:pending,in_progress,completed'
            ],

            'start_date' => [
                'required',
                'date'
            ],

            'completion_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date'
            ],

            'notes' => [
                'nullable',
                'string'
            ],
        ]);

        Maintenance::create($validated);

        return redirect()
            ->route('admin.maintenances.index')
            ->with(
                'success',
                'Maintenance record created successfully.'
            );
    }

    /**
     * Display maintenance details.
     */
    public function show(Maintenance $maintenance)
    {
        $maintenance->load('vehicle');

        return view(
            'admin.maintenances.show',
            compact('maintenance')
        );
    }

    /**
     * Show edit maintenance form.
     */
    public function edit(Maintenance $maintenance)
    {
        $vehicles = Vehicle::all();

        return view(
            'admin.maintenances.edit',
            compact(
                'maintenance',
                'vehicles'
            )
        );
    }

    /**
     * Update maintenance record.
     */
    public function update(
        Request $request,
        Maintenance $maintenance
    ) {
        $validated = $request->validate([

            'vehicle_id' => [
                'required',
                'exists:vehicles,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'maintenance_type' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'cost' => [
                'required',
                'numeric',
                'min:0'
            ],

            'status' => [
                'required',
                'in:pending,in_progress,completed'
            ],

            'start_date' => [
                'required',
                'date'
            ],

            'completion_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date'
            ],

            'notes' => [
                'nullable',
                'string'
            ],
        ]);

        $maintenance->update($validated);

        return redirect()
            ->route('admin.maintenances.index')
            ->with(
                'success',
                'Maintenance record updated successfully.'
            );
    }

    /**
     * Delete maintenance record.
     */
    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return redirect()
            ->route('admin.maintenance.index')
            ->with(
                'success',
                'Maintenance record deleted successfully.'
            );
    }
}