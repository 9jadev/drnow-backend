<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{

    protected $table = "bookings";
    protected $guarded = [];
    const OPEN = "OPEN";
    const CLOSED = "CLOSED";

    const REOPEN = "REOPEN";
    const INITALIZED = "INITALIZED";
    //
}
