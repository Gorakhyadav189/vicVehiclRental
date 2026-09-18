<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Vehicle;

class Maintenance extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'vehicle_id',
        'title',
        'maintenance_type',
        'description',
        'cost',
        'status',
        'start_date',
        'completion_date',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'completion_date' => 'date',
        'cost' => 'decimal:2',
    ];

    /**
     * Maintenance belongs to a vehicle.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}