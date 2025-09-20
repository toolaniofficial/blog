<?php

// app/Models/Setting.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_logo',
        'contact_email',
        'contact_phone',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'seo_title',
        'seo_description',
        'support_info',
    ];
}
