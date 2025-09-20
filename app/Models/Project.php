<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // use hasfactory
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'url',
        'technologies',
    ];

    // Project.php
    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id'); // or 'creator_id' depending on your schema
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class, 'project_technology')->withTimestamps();
    }
}
