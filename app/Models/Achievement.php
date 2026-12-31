<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'staff_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(MemberRegistration::class, 'member_registration_id');
    }

    public function nonoman(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}
