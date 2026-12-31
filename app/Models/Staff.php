<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'division_id',
        'class_name',
        'school',
        'birth_place',
        'birth_date',
        'reason',
        'position',
        'position_en',
        'photo',
        'payment_proof',
        'category',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
