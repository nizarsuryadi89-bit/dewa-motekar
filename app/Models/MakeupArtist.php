<?php

namespace App\Models;

use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MakeupArtist extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'specialty',
        'specialty_en',
        'bio',
        'bio_en',
        'price',
        'whatsapp_number',
        'photo',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(MakeupBooking::class);
    }

    public function isBookedOn(string $date): bool
    {
        return $this->bookings()
            ->whereDate('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->exists();
    }
}
