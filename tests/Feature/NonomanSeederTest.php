<?php

use App\Models\Staff;
use Database\Seeders\NonomanSeeder;

beforeEach(function (): void {
    $this->withoutVite();
});

test('nonoman seeder imports deduplicated sanggar members idempotently', function (): void {
    Staff::create([
        'name' => 'Budi Santoso',
        'position' => 'Ketua Sanggar',
        'category' => 'manajemen',
    ]);

    $this->seed(NonomanSeeder::class);
    $firstCount = Staff::count();

    $this->seed(NonomanSeeder::class);
    $secondCount = Staff::count();

    expect($firstCount)->toBe(605)
        ->and($secondCount)->toBe(605)
        ->and(Staff::where('name', 'Budi Santoso')->first()?->category)->toBe('manajemen')
        ->and(Staff::where('name', 'Zayna Wilsha Alfarizqia')->first()?->category)->toBe('sanggar');
});

test('nonoman page ignores invalid category query and supports search', function (): void {
    Staff::create([
        'name' => 'Zayna Wilsha Alfarizqia',
        'position' => 'Anggota TKBalita Kijang',
        'category' => 'sanggar',
    ]);

    $this->get('/nonoman?category=tidak-valid')
        ->assertSuccessful()
        ->assertDontSee('Tidak-valid')
        ->assertSee('Zayna Wilsha Alfarizqia');

    $this->get('/nonoman?q=Kijang')
        ->assertSuccessful()
        ->assertSee('Zayna Wilsha Alfarizqia');

    $this->get('/nonoman?q=TidakAdaNamaIni')
        ->assertSuccessful()
        ->assertDontSee('Zayna Wilsha Alfarizqia');
});
