<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Schedule extends Model
{
    use Translatable;

    protected $fillable = [
        'day',
        'start_time',
        'end_time',
        'activity',
        'activity_en',
        'location',
        'location_en',
        'is_active',
        'user_id',
        'employee_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function coaches(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_schedule')->withTimestamps();
    }
}
