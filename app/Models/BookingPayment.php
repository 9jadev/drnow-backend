<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingPayment extends Model
{
    protected $table = "booking_payments";
    protected $guarded = [];
    const PENDING = "PENDING";
    const PAID = "PAID";
    const FAILED = "FAILED";
    const REFUNDED = "REFUNDED";
    const PARTIALLY_REFUNDED = "PARTIALLY_REFUNDED";

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
