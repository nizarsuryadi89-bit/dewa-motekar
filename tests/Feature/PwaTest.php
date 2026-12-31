<?php

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->withoutVite();
});

test('pwa web app manifest returns valid json with dynamic site settings', function (): void {
    Setting::create([
        'site_name' => 'Dewa Motekar',
        'motto' => 'Ngamumule Budaya Sunda',
        'logo' => 'settings/01M0V5WYQZQXA27VC99P5Q1ZWX.jpg',
    ]);

    $response = $this->get('/manifest.webmanifest')
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'application/manifest+json; charset=utf-8');

    $data = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

    expect($data['name'])->toBe('Dewa Motekar')
        ->and($data['display'])->toBe('standalone')
        ->and($data['theme_color'])->toBe('#9e1b32')
        ->and($data['background_color'])->toBe('#4c0f1b')
        ->and($data['start_url'])->toBe('/')
        ->and($data['icons'])->toHaveCount(3)
        ->and($data['shortcuts'])->toHaveCount(4);
});

test('pwa icons return png images for all required sizes', function (string $variant): void {
    $this->get('/pwa/icon/'.$variant)
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'image/png');
})->with(['192', '512', 'maskable', 'apple']);

test('pwa icons dynamically render from uploaded setting logo', function (): void {
    Storage::fake('public');
    $path = UploadedFile::fake()->image('logo.png', 200, 200)->store('settings', 'public');

    Setting::create([
        'site_name' => 'Dewa Motekar',
        'logo' => $path,
    ]);

    $this->get('/pwa/icon/192')
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'image/png');
});

test('offline page and pwa meta tags render cleanly on frontend and admin', function (): void {
    $this->get('/offline')
        ->assertSuccessful()
        ->assertSee('Koneksi Internet Terputus')
        ->assertSee('Coba Muat Ulang');

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('rel="manifest"', false)
        ->assertSee('/manifest.webmanifest', false)
        ->assertSee('navigator.serviceWorker.register', false)
        ->assertSee('dm-pwa-install', false);

    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('rel="manifest"', false)
        ->assertSee('/manifest.webmanifest', false);

    expect(is_file(public_path('sw.js')))->toBeTrue();
});
