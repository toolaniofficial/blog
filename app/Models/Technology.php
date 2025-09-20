<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    protected $fillable = ['name', 'slug'];

    /**
     * Many-to-Many: A technology can belong to many projects.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_technology', 'technology_id', 'project_id')
                    ->withTimestamps();
    }
}
