<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class HeroSlider extends Model
{
    use Translatable;

    protected $fillable = [
        'title',
        'title_en',
        'subtitle',
        'subtitle_en',
        'image',
        'sort_order',
        'is_active',
    ];
}
