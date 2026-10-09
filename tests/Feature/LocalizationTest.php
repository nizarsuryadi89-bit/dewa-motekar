<?php

use Database\Factories\DivisionFactory;
use Database\Factories\HeroSliderFactory;
use Database\Factories\ProgramFactory;
use Database\Factories\ScheduleFactory;
use Database\Factories\ServiceFactory;
use Database\Factories\SettingFactory;
use Database\Factories\StaffFactory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->withoutVite();
});

test('public pages render in the selected language', function (string $path, string $locale): void {
    $this->withSession(['locale' => $locale])->get($path)
        ->assertSuccessful()
        ->assertSee('<html lang="'.$locale.'"', false)
        ->assertSee($locale === 'en' ? 'Programs & Events' : 'Program dan Agenda')
        ->assertSee($locale === 'en' ? 'Guest Performances' : 'Bintang Tamu')
        ->assertSee($locale === 'en' ? 'Our Team' : 'Data Nonoman')
        ->assertDontSee('messages.');
})->with([
    '/', '/profil', '/profil/selayang-pandang', '/profil/struktur-organisasi',
    '/profil/visi-misi', '/profil/sejarah', '/program', '/agenda', '/pelayanan',
    '/pelayanan/bintang-tamu', '/pelayanan/upacara-adat', '/pelayanan/sanggar-tari',
    '/sewa-kostum', '/nonoman', '/nonoman/sanggar', '/nonoman/manajemen',
    '/nonoman/karyawan', '/daftar',
])->with(['id', 'en']);

test('language selection persists between pages and can switch back', function (): void {
    $this->from('/daftar')->get('/lang/en')
        ->assertRedirect('/daftar')
        ->assertSessionHas('locale', 'en');
    $this->get('/daftar')->assertSee('Payment Proof')->assertSee('Place of Birth');
    $this->get('/program')->assertSee('Programs & Events');

    $this->from('/program')->get('/lang/id')
        ->assertRedirect('/program')
        ->assertSessionHas('locale', 'id');
    $this->get('/daftar')->assertSee('Bukti Transfer / Bayar')->assertSee('Tempat Lahir');
});

test('unsupported languages do not change the selected language', function (): void {
    $this->withSession(['locale' => 'id'])->get('/lang/fr')
        ->assertNotFound()
        ->assertSessionHas('locale', 'id');
});

test('an unsupported session language falls back to the configured language', function (): void {
    config(['app.locale' => 'id']);

    $this->withSession(['locale' => 'fr'])->get('/')
        ->assertSuccessful()
        ->assertSee('<html lang="id"', false)
        ->assertSee('Program dan Agenda');
});

test('home displays English database content and day names', function (): void {
    SettingFactory::new()->create(['motto' => 'Moto Indonesia', 'motto_en' => 'Preserve our heritage', 'announcement' => 'Pengumuman Indonesia', 'announcement_en' => 'Registration is open']);
    HeroSliderFactory::new()->create(['title' => 'Judul Indonesia', 'title_en' => 'Join our studio', 'subtitle' => 'Subjudul Indonesia', 'subtitle_en' => 'Learn traditional arts']);
    ScheduleFactory::new()->create(['activity_en' => 'Dance Training', 'location_en' => 'Main Studio']);

    $this->withSession(['locale' => 'en'])->get('/')
        ->assertSee('Join our studio')->assertSee('Learn traditional arts')
        ->assertSee('See More')->assertSee('Preserve our heritage')
        ->assertSee('Registration is open')->assertSee('Monday')
        ->assertSee('Dance Training')->assertSee('Main Studio')
        ->assertDontSee('Judul Indonesia')->assertDontSee('Moto Indonesia');
});

test('profile pages use stored English translations', function (): void {
    SettingFactory::new()->create([
        'about_us' => 'Tentang Indonesia', 'about_us_en' => 'About our studio',
        'vision' => 'Visi Indonesia', 'vision_en' => 'Our vision',
        'mission' => 'Misi Indonesia', 'mission_en' => 'Our mission',
        'history' => 'Sejarah Indonesia', 'history_en' => 'Our beginnings',
    ]);

    $this->withSession(['locale' => 'en'])->get('/profil')->assertSee('About our studio')->assertSee('Our vision')->assertSee('Our mission');
    $this->get('/profil/selayang-pandang')->assertSee('About our studio')->assertDontSee('Tentang Indonesia');
    $this->get('/profil/visi-misi')->assertSee('Our vision')->assertSee('Our mission');
    $this->get('/profil/sejarah')->assertSee('Our beginnings')->assertDontSee('Sejarah Indonesia');
});

test('optional English content is visible when the Indonesian field is empty', function (): void {
    SettingFactory::new()->create(['announcement_en' => 'English announcement', 'about_us_en' => 'English overview', 'vision_en' => 'English vision', 'mission_en' => 'English mission']);
    StaffFactory::new()->create(['position' => null, 'position_en' => 'Dance Instructor']);

    $this->withSession(['locale' => 'en'])->get('/')->assertSee('English announcement');
    $this->get('/profil')->assertSee('English overview')->assertSee('English vision')->assertSee('English mission');
    $this->get('/nonoman')->assertSee('Dance Instructor');
});

test('programs services and team positions support English database content', function (): void {
    ProgramFactory::new()->create(['title' => 'Program Indonesia', 'title_en' => 'Dance Workshop', 'description_en' => 'Learn traditional dance']);
    ServiceFactory::new()->create(['name' => 'Layanan Indonesia', 'name_en' => 'Live Performance', 'description_en' => 'Performances for your event']);
    StaffFactory::new()->create(['position_en' => 'Dance Instructor']);

    $this->withSession(['locale' => 'en'])->get('/program')->assertSee('Dance Workshop')->assertSee('Learn traditional dance');
    $this->get('/pelayanan')->assertSee('Live Performance')->assertSee('Performances for your event');
    $this->get('/nonoman/sanggar')->assertSee('Dance Instructor')->assertSee('Studio');
});

test('missing or blank English content falls back to Indonesian', function (?string $translation): void {
    ProgramFactory::new()->create(['title' => 'Program Asli', 'title_en' => $translation]);

    $this->withSession(['locale' => 'en'])->get('/program')->assertSee('Program Asli');
})->with([null, '', '   ']);

test('registration validation uses the selected language', function (string $locale, string $error): void {
    $this->followingRedirects()->withSession(['locale' => $locale])->from('/daftar')->post('/daftar', [])
        ->assertSuccessful()
        ->assertSee($error);
})->with([
    ['id', 'Nama Lengkap wajib diisi.'],
    ['en', 'The Full Name field is required.'],
]);

test('registration confirmation uses the selected language', function (string $locale, string $confirmation): void {
    Storage::fake('public');
    $division = DivisionFactory::new()->create();

    $this->withSession(['locale' => $locale])->post('/daftar', [
        'name' => 'Test Member', 'phone' => '081234567890', 'address' => 'Bandung',
        'division_id' => $division->id, 'reason' => 'Learn dance',
        'class_name' => 'Dance Class', 'birth_place' => 'Bandung', 'birth_date' => '2000-01-01',
        'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
    ])->assertRedirect(route('registration.create'))->assertSessionHas('success', $confirmation);
})->with([
    ['id', 'Pendaftaran Anda berhasil dikirim dan sedang dalam proses peninjauan.'],
    ['en', 'Your registration has been successfully submitted and is under review.'],
]);
