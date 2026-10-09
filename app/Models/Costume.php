<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Costume extends Model
{
    use HasFactory, \App\Traits\Translatable;

    protected $fillable = [
        'name', 'name_en', 'slug', 'description', 'description_en',
        'price', 'size', 'stock', 'image', 'is_available'
    ];
}
