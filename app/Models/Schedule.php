<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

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
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
