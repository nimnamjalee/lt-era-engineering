<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'location',
        'cover_image',
        'description',
        'client_name',
        'start_date',
        'completion_date',
        'status',
        'is_published',

        // Additional Project Details
        'objectives',
        'scope_of_work',
        'engineering_solutions',
        'challenges',
        'outcomes',
        'technologies',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'completion_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    // Project Image Gallery Relationship
    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }
}
