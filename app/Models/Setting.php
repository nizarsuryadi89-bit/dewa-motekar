<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use Translatable;

    protected $fillable = [
        'site_name',
        'logo',
        'whatsapp_number',
        'footer_description',
        'footer_description_en',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'about_us',
        'about_us_en',
        'vision',
        'vision_en',
        'mission',
        'mission_en',
        'address',
        'email',
        'motto',
        'motto_en',
        'announcement',
        'announcement_en',
        'history',
        'history_en',
        'branch_locations',
        'organizational_structure',
    ];
}
