<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class JobVacancy extends Model
{
    protected $fillable = [
        'job_title',
        'department',
        'location',
        'employment_type',
        'description',
        'responsibilities',
        'qualifications',
        'application_deadline',
        'is_active',
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'is_active' => 'boolean',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function isExpired(): bool
    {
        return $this->application_deadline->isPast();
    }

    public function isOpen(): bool
    {
        return $this->is_active
            && $this->application_deadline->endOfDay()->isFuture();
    }
}