<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'description',
        'description_en',
        'price',
        'image',
        'is_available',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ServiceItem::class)->orderBy('sort_order')->orderBy('id');
    }
}
