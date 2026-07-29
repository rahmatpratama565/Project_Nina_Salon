<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reservation_id',
        'payment_method',
        'payment_type',
        'total_amount',
        'dp_amount',
        'remaining_amount',
        'payment_status',
        'transaction_code',
        'snap_token',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}