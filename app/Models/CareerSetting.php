<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerSetting extends Model
{
    protected $fillable = [
        'heading',
        'introduction',
        'team_size',
        'team_description',
    ];

    protected $casts = [
        'team_size' => 'integer',
    ];
}