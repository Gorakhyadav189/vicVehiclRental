<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [

        'booking_number',

        'user_id',

        'vehicle_id',

        'pickup_location',

        'drop_location',

        'pickup_date',

        'drop_date',

        'price_per_day',

        'total_days',

        'total_amount',

        'discount_amount',

        'coupon_code',

        'payment_status',

        'stripe_session_id',

        'stripe_payment_intent_id',

        'paid_at',

        'status',

        'notes',

        'invoice_number',

        'invoice_generated_at',
        'stripe_refund_id',

        'refund_amount',

        'refunded_at',

    ];


    protected $casts = [

        'pickup_date' => 'date',

        'drop_date' => 'date',

        'paid_at' => 'datetime',

        'invoice_generated_at' => 'datetime',

        'refunded_at' => 'datetime',

        'price_per_day' => 'decimal:2',

        'total_amount' => 'decimal:2',

        'discount_amount' => 'decimal:2',

        'refund_amount' => 'decimal:2',

    ];

    /*
    |--------------------------------------------------------------------------
    | Customer
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Vehicle
    |--------------------------------------------------------------------------
    */

    public function vehicle()
    {
        return $this->belongsTo(
            Vehicle::class
        );
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}