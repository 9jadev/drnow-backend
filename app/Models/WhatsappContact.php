<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappContact extends Model
{
    protected $fillable = [
        'wa_id',
        'name',
        'profile',
    ];

    protected $casts = [
        'profile' => 'array',
    ];

    // A contact can have many messages
    public function messages()
    {
        return $this->hasMany(WhatsappMessage::class, 'from', 'wa_id');
    }
}
