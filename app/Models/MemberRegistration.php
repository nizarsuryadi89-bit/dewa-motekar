<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberRegistration extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'division_id',
        'reason',
        'status',
        'photo',
        'class_name',
        'birth_place',
        'birth_date',
        'payment_proof',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
