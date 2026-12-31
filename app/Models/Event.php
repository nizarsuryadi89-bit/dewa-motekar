<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'event_date',
        'event_time',
        'location',
        'location_en',
        'description',
        'description_en',
        'poster',
    ];
}
