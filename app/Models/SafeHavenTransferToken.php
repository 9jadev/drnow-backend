<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SafeHavenTransferToken extends Model
{
    use HasFactory;
    protected $table = "safe_haven_transfer_tokens";
    protected $guarded = [];
}
