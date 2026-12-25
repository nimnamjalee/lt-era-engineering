<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'video_path',
        'thumbnail',
        'is_published',
    ];
}
