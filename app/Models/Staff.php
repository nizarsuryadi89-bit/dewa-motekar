<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'position',
        'position_en',
        'photo',
        'category',
    ];
}
