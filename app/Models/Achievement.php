<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use Translatable;

    protected $fillable = [
        'title',
        'title_en',
        'year',
        'organizer',
        'organizer_en',
        'description',
        'description_en',
        'image',
        'user_id',
        'type',
        'member_registration_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function student()
    {
        return $this->belongsTo(MemberRegistration::class, 'member_registration_id');
    }
}
