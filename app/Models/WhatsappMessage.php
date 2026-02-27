<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappMessage extends Model
{
    protected $guarded = [
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'content' => 'array',
        'context' => 'array',
        'contacts' => 'array',
        'metadata' => 'array',
    ];
}
