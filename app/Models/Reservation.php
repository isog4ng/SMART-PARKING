<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'parking_lot_id',
        'parking_lot_name',
        'entrance',
        'area',
        'slot_code',
        'booking_type',
        'plate_number',
        'vehicle_type',
        'payment_method',
        'check_in',
        'check_out',
        'duration_label',
        'parking_fee',
        'service_fee',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'check_in'    => 'datetime',
            'check_out'   => 'datetime',
            'parking_fee' => 'integer',
            'service_fee' => 'integer',
            'total_price' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
