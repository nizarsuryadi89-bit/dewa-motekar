<?php

use App\Models\MakeupArtist;
use App\Models\MakeupBooking;
use App\Models\Service;
use App\Models\ServiceItem;

beforeEach(function (): void {
    $this->withoutVite();
});

test('service page renders editable catalog items', function (): void {
    $service = Service::create([
        'name' => 'Upacara Adat',
        'slug' => 'upacara-adat',
        'description' => '<p>Layanan upacara adat Sunda.</p>',
        'is_available' => true,
    ]);

    ServiceItem::create([
        'service_id' => $service->id,
        'name' => 'Paket Mapag Panganten Lengkap',
        'description' => 'Lengser, penari merak, dan gamelan.',
        'price' => 3500000,
        'is_available' => true,
        'sort_order' => 1,
    ]);

    $this->get('/pelayanan/upacara-adat')
        ->assertSuccessful()
        ->assertSee('Upacara Adat')
        ->assertSee('Paket Mapag Panganten Lengkap');
});

test('makeup artist booking enforces first-come-first-served per date', function (): void {
    $artist = MakeupArtist::create([
        'name' => 'Teh Rina MUA',
        'specialty' => 'Rias Tari Tradisional',
        'price' => 500000,
        'is_active' => true,
    ]);

    $date = now()->addDays(5)->toDateString();

    // First booking succeeds
    $this->post('/pelayanan/makeup-tari/book', [
        'makeup_artist_id' => $artist->id,
        'booking_date' => $date,
        'customer_name' => 'Siti',
        'customer_phone' => '081234567890',
    ])->assertRedirect(route('services.makeup-tari', ['date' => $date]))
        ->assertSessionHas('booking_success');

    expect(MakeupBooking::count())->toBe(1);

    // Second booking on the same date is rejected
    $this->post('/pelayanan/makeup-tari/book', [
        'makeup_artist_id' => $artist->id,
        'booking_date' => $date,
        'customer_name' => 'Dewi',
        'customer_phone' => '081298765432',
    ])->assertRedirect(route('services.makeup-tari', ['date' => $date]))
        ->assertSessionHasErrors('booking');

    expect(MakeupBooking::count())->toBe(1);

    // Different date is still available
    $otherDate = now()->addDays(6)->toDateString();
    $this->post('/pelayanan/makeup-tari/book', [
        'makeup_artist_id' => $artist->id,
        'booking_date' => $otherDate,
        'customer_name' => 'Dewi',
        'customer_phone' => '081298765432',
    ])->assertRedirect(route('services.makeup-tari', ['date' => $otherDate]))
        ->assertSessionHas('booking_success');

    expect(MakeupBooking::count())->toBe(2);
});
