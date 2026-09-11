<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_name',
        'brand',
        'model',
        'vehicle_number',
        'vehicle_type',
        'fuel_type',
        'transmission',
        'seats',
        'price_per_day',
        'price_per_hour',
        'status',
        'image',
        'description',
    ];
    public function maintenances(): HasMany
{
    return $this->hasMany(Maintenance::class);
}
}
