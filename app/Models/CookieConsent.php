<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CookieConsent extends Model
{
    use HasFactory;

    protected $fillable = ['visitor_id', 'consent', 'preferences'];

    protected $casts = [
        'preferences' => 'array',
        'consent' => 'boolean',
    ];
}
