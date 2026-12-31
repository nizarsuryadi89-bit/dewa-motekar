<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use Translatable;

    protected $fillable = [
        'title',
        'title_en',
        'type',
        'image',
        'youtube_url',
        'sort_order',
        'description_en',
    ];
}
