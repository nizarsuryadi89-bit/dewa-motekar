<?php

use App\Filament\Resources\AchievementResource;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\AttendanceResource;
use App\Filament\Resources\CostumeResource;
use App\Filament\Resources\DivisionResource;
use App\Filament\Resources\EmployeeResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\GalleryResource;
use App\Filament\Resources\HeroSliderResource;
use App\Filament\Resources\InboxResource;
use App\Filament\Resources\MemberRegistrationResource;
use App\Filament\Resources\ProgramResource;
use App\Filament\Resources\ScheduleResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Resources\SettingResource;
use App\Filament\Resources\StaffResource;
use App\Filament\Resources\UserResource;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Attendance;
use App\Models\Costume;
use App\Models\Division;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\HeroSlider;
use App\Models\Inbox;
use App\Models\MemberRegistration;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->withoutVite();
});

test('only admin and pelatih roles can access the admin panel', function (): void {
    $panel = Filament::getPanel('admin');

    $admin = User::factory()->create(['role' => 'admin']);
    $pelatih = User::factory()->create(['role' => 'pelatih']);
    $member = User::factory()->create(['role' => 'member']);

    expect($admin->canAccessPanel($panel))->toBeTrue()
        ->and($pelatih->canAccessPanel($panel))->toBeTrue()
        ->and($member->canAccessPanel($panel))->toBeFalse();
});

test('pelatih cannot access create or edit pages of admin-only filament resources', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $pelatih = User::factory()->create(['role' => 'pelatih']);
    $setting = Setting::create(['site_name' => 'Dewa Motekar']);
    $program = Program::create(['title' => 'Tari Jaipong', 'slug' => 'tari-jaipong']);

    $this->actingAs($pelatih);

    $adminOnlyResources = [
        UserResource::class,
        SettingResource::class,
        ArticleResource::class,
        DivisionResource::class,
        EventResource::class,
        GalleryResource::class,
        HeroSliderResource::class,
        InboxResource::class,
        ServiceResource::class,
        CostumeResource::class,
        ProgramResource::class,
        StaffResource::class,
        EmployeeResource::class,
    ];

    foreach ($adminOnlyResources as $resource) {
        expect($resource::canViewAny())->toBeFalse()
            ->and($resource::canCreate())->toBeFalse()
            ->and($resource::canDeleteAny())->toBeFalse();
    }

    expect(UserResource::canEdit($admin))->toBeFalse()
        ->and(UserResource::canDelete($admin))->toBeFalse()
        ->and(SettingResource::canEdit($setting))->toBeFalse()
        ->and(ProgramResource::canEdit($program))->toBeFalse();

    $this->get('/admin/users')->assertForbidden();
    $this->get('/admin/users/create')->assertForbidden();
    $this->get('/admin/users/'.$admin->id.'/edit')->assertForbidden();
    $this->get('/admin/settings/'.$setting->id.'/edit')->assertForbidden();
    $this->get('/admin/programs')->assertForbidden();
    $this->get('/admin/costumes')->assertForbidden();
    $this->get('/admin/staff')->assertForbidden();
    $this->get('/admin/employees')->assertForbidden();
});

test('admin has full access to admin-only resources but cannot delete themselves', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $otherUser = User::factory()->create(['role' => 'pelatih']);

    $this->actingAs($admin);

    expect(UserResource::canViewAny())->toBeTrue()
        ->and(UserResource::canCreate())->toBeTrue()
        ->and(UserResource::canEdit($otherUser))->toBeTrue()
        ->and(UserResource::canDelete($otherUser))->toBeTrue()
        ->and(UserResource::canDelete($admin))->toBeFalse();
});

test('pelatih cannot modify schedules, bulk delete registrations, or edit other coaches records', function (): void {
    $pelatihA = User::factory()->create(['role' => 'pelatih']);
    $pelatihB = User::factory()->create(['role' => 'pelatih']);
    $division = Division::create(['name' => 'Tari', 'slug' => 'tari']);

    $schedule = Schedule::create([
        'day' => 'Senin',
        'start_time' => '15:00',
        'end_time' => '17:00',
        'activity' => 'Latihan Tari',
        'user_id' => $pelatihA->id,
        'is_active' => true,
    ]);

    $registration = MemberRegistration::create([
        'name' => 'Siti',
        'phone' => '081234567890',
        'address' => 'Bandung',
        'division_id' => $division->id,
        'reason' => 'Belajar tari',
        'status' => 'Menunggu',
    ]);

    $attendanceA = Attendance::create([
        'date' => '2026-08-25',
        'division_id' => $division->id,
        'user_id' => $pelatihA->id,
    ]);

    $attendanceB = Attendance::create([
        'date' => '2026-08-26',
        'division_id' => $division->id,
        'user_id' => $pelatihB->id,
    ]);

    $achievementB = Achievement::create([
        'title' => 'Juara 1',
        'year' => '2026',
        'user_id' => $pelatihB->id,
        'type' => 'Sanggar',
    ]);

    $this->actingAs($pelatihA);

    expect(ScheduleResource::canCreate())->toBeFalse()
        ->and(ScheduleResource::canEdit($schedule))->toBeFalse()
        ->and(ScheduleResource::canDelete($schedule))->toBeFalse()
        ->and(ScheduleResource::canDeleteAny())->toBeFalse()
        ->and(MemberRegistrationResource::canDelete($registration))->toBeFalse()
        ->and(MemberRegistrationResource::canDeleteAny())->toBeFalse()
        ->and(AttendanceResource::canEdit($attendanceA))->toBeTrue()
        ->and(AttendanceResource::canEdit($attendanceB))->toBeFalse()
        ->and(AttendanceResource::canDelete($attendanceB))->toBeFalse()
        ->and(AchievementResource::canEdit($achievementB))->toBeFalse()
        ->and(AchievementResource::canDelete($achievementB))->toBeFalse();
});

test('unpublished articles are not publicly accessible', function (): void {
    $draft = Article::create([
        'title' => 'Draft Berita',
        'slug' => 'draft-berita',
        'content' => '<p>Rahasia</p>',
        'is_published' => false,
    ]);

    $published = Article::create([
        'title' => 'Berita Resmi',
        'slug' => 'berita-resmi',
        'content' => '<p>Konten publik</p>',
        'is_published' => true,
        'published_at' => now(),
    ]);

    $this->get('/berita/'.$draft->slug)->assertNotFound();
    $this->get('/berita/'.$published->slug)->assertSuccessful()->assertSee('Berita Resmi');
});

test('rich html content is sanitized against script injection', function (): void {
    $article = Article::create([
        'title' => 'Artikel Uji',
        'slug' => 'artikel-uji',
        'content' => '<p>Halo</p><script>alert("xss")</script><a href="javascript:alert(1)">klik</a>',
        'is_published' => true,
        'published_at' => now(),
    ]);

    $this->get('/berita/'.$article->slug)
        ->assertSuccessful()
        ->assertSee('Halo')
        ->assertDontSee('<script>alert("xss")</script>', false)
        ->assertDontSee('javascript:alert(1)', false);
});

test('external page images are rendered directly without storage prefix', function (): void {
    $this->get('/agenda')
        ->assertSuccessful()
        ->assertSee('https://picsum.photos/seed/agenda/1200/600', false)
        ->assertDontSee('/storage/https://picsum.photos', false);
});

test('program search filters safely by keyword', function (): void {
    Program::create([
        'title' => 'Kelas Tari Jaipong',
        'slug' => 'kelas-tari-jaipong',
        'description' => '<p>Belajar tari tradisional</p>',
    ]);

    Program::create([
        'title' => 'Kelas Karawitan',
        'slug' => 'kelas-karawitan',
        'description' => '<p>Belajar gamelan Sunda</p>',
    ]);

    $this->get('/program?q=Jaipong')
        ->assertSuccessful()
        ->assertSee('Kelas Tari Jaipong')
        ->assertDontSee('Kelas Karawitan');

    $this->get('/program?q='.urlencode("' OR '1'='1"))
        ->assertSuccessful()
        ->assertDontSee('Kelas Tari Jaipong')
        ->assertDontSee('Kelas Karawitan');
});

test('registration endpoint enforces rate limiting', function (): void {
    Storage::fake('public');
    $division = Division::create(['name' => 'Musik', 'slug' => 'musik']);

    $payload = [
        'name' => 'Peserta Uji',
        'phone' => '081234567890',
        'address' => 'Bandung',
        'division_id' => $division->id,
        'reason' => 'Ingin belajar',
        'class_name' => 'Kelas Musik',
        'birth_place' => 'Bandung',
        'birth_date' => '2002-01-01',
    ];

    for ($attempt = 1; $attempt <= 10; $attempt++) {
        $this->post('/daftar', [
            ...$payload,
            'payment_proof' => UploadedFile::fake()->image("proof-{$attempt}.jpg"),
        ])->assertRedirect(route('registration.create'));
    }

    $this->post('/daftar', [
        ...$payload,
        'payment_proof' => UploadedFile::fake()->image('proof-11.jpg'),
    ])->assertTooManyRequests();
});

test('refactored admin dashboard renders custom widgets and navigation for admin', function (): void {
    $admin = User::factory()->create(['name' => 'Nizar Admin', 'role' => 'admin']);
    $division = Division::create(['name' => 'Tari Tradisional', 'slug' => 'tari-tradisional']);

    MemberRegistration::create([
        'name' => 'Alya Putri',
        'phone' => '081234567890',
        'address' => 'Bandung',
        'division_id' => $division->id,
        'reason' => 'Ingin berlatih',
        'status' => 'Menunggu',
    ]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertSuccessful()
        ->assertSee('Nizar Admin')
        ->assertSee('Administrator')
        ->assertSee('Lihat Website')
        ->assertSee('Operasional Sanggar')
        ->assertSee('Konten &amp; Publikasi', false)
        ->assertSee('Sebaran Pendaftar per Divisi')
        ->assertSee('Agenda &amp; Acara Mendatang', false)
        ->assertSee('Pendaftar Anggota Terbaru')
        ->assertSee('Alya Putri')
        ->assertDontSee('FilamentInfoWidget')
        ->assertDontSee('Prestasis');
});

test('refactored admin dashboard renders tailored widgets for pelatih', function (): void {
    $pelatih = User::factory()->create(['name' => 'Kang Pelatih', 'role' => 'pelatih']);

    $this->actingAs($pelatih)
        ->get('/admin')
        ->assertSuccessful()
        ->assertSee('Kang Pelatih')
        ->assertSee('Pelatih Sanggar')
        ->assertSee('Jadwal Mengajar Aktif')
        ->assertSee('Jadwal Mengajar Anda')
        ->assertDontSee('Sebaran Pendaftar per Divisi');
});

test('admin login page renders cleanly with custom brand', function (): void {
    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('Studio Admin');
});

test('member registration edit page renders structured review layout', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $division = Division::create(['name' => 'Tari Daerah', 'slug' => 'tari-daerah']);
    $registration = MemberRegistration::create([
        'name' => 'Khanza Hafidza',
        'email' => 'khanza@example.com',
        'phone' => '08999770477',
        'address' => 'Bandung',
        'division_id' => $division->id,
        'reason' => 'Ingin mengembangkan bakat',
        'status' => 'Diterima',
    ]);

    $this->actingAs($admin)
        ->get('/admin/member-registrations/'.$registration->id.'/edit')
        ->assertSuccessful()
        ->assertSee('Tinjau Pendaftar')
        ->assertSee('Khanza Hafidza')
        ->assertSee('Informasi Pendaftar')
        ->assertSee('Dokumen &amp; Berkas', false)
        ->assertSee('Verifikasi Status')
        ->assertSee('Hubungi WhatsApp');
});

test('all filament resource edit pages and profile page render consistently without errors', function (): void {
    $admin = User::factory()->create(['role' => 'admin']);
    $pelatih = User::factory()->create(['role' => 'pelatih']);
    $division = Division::create(['name' => 'Tari', 'slug' => 'tari']);
    $schedule = Schedule::create([
        'day' => 'Senin',
        'start_time' => '15:00',
        'end_time' => '17:00',
        'activity' => 'Latihan Tari',
        'user_id' => $pelatih->id,
        'is_active' => true,
    ]);
    $attendance = Attendance::create([
        'date' => '2026-08-25',
        'division_id' => $division->id,
        'user_id' => $admin->id,
    ]);
    $staff = Staff::create(['name' => 'Kang Asep', 'category' => 'sanggar']);
    $program = Program::create(['title' => 'Kelas Tari', 'slug' => 'kelas-tari']);
    $service = Service::create(['name' => 'Upacara Adat', 'slug' => 'upacara-adat', 'description' => '<p>Layanan adat</p>']);
    $costume = Costume::create(['name' => 'Kebaya', 'slug' => 'kebaya', 'price' => 150000, 'stock' => 2]);
    $article = Article::create(['title' => 'Berita', 'slug' => 'berita', 'content' => '<p>Isi</p>', 'is_published' => true]);
    $event = Event::create(['name' => 'Festival', 'slug' => 'festival', 'event_date' => '2026-10-15', 'location' => 'Bandung']);
    $achievement = Achievement::create(['title' => 'Juara 1', 'year' => '2026', 'type' => 'Sanggar', 'user_id' => $admin->id]);
    $gallery = Gallery::create(['title' => 'Foto Pentas', 'type' => 'photo', 'sort_order' => 1]);
    $slider = HeroSlider::create(['title' => 'Slide 1', 'image' => 'sliders/sample.jpg', 'sort_order' => 1, 'is_active' => true]);
    $inbox = Inbox::create(['name' => 'Budi', 'subject' => 'Tanya Jadwal', 'message' => 'Halo', 'is_read' => false]);
    $setting = Setting::create(['site_name' => 'Dewa Motekar']);

    $this->actingAs($admin);

    $urls = [
        ScheduleResource::getUrl('edit', ['record' => $schedule]),
        AttendanceResource::getUrl('edit', ['record' => $attendance]),
        StaffResource::getUrl('edit', ['record' => $staff]),
        ProgramResource::getUrl('edit', ['record' => $program]),
        ServiceResource::getUrl('edit', ['record' => $service]),
        CostumeResource::getUrl('edit', ['record' => $costume]),
        DivisionResource::getUrl('edit', ['record' => $division]),
        ArticleResource::getUrl('edit', ['record' => $article]),
        EventResource::getUrl('edit', ['record' => $event]),
        AchievementResource::getUrl('edit', ['record' => $achievement]),
        GalleryResource::getUrl('edit', ['record' => $gallery]),
        HeroSliderResource::getUrl('edit', ['record' => $slider]),
        InboxResource::getUrl('edit', ['record' => $inbox]),
        SettingResource::getUrl('edit', ['record' => $setting]),
        UserResource::getUrl('edit', ['record' => $pelatih]),
        '/admin/profile',
    ];

    foreach ($urls as $url) {
        $this->get($url)->assertSuccessful();
    }
});

test('public storage fallback route serves valid files and blocks path traversal', function (): void {
    Storage::fake('public');
    Storage::disk('public')->put('banners/test.txt', 'hello-storage');

    expect(Storage::url('banners/test.txt'))->toBe('/storage/banners/test.txt');

    $this->get('/storage/banners/test.txt')
        ->assertSuccessful();

    $this->get('/storage/../.env')->assertNotFound();
    $this->get('/storage/missing-file.jpg')->assertNotFound();
});

test('website and admin logos dynamically reflect website settings', function (): void {
    Setting::create([
        'site_name' => 'Dewa Motekar',
        'logo' => 'settings/custom-logo.png',
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('/storage/settings/custom-logo.png', false);

    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('/storage/settings/custom-logo.png', false);
});

test('demo seeder populates all modules idempotently for owner demo', function (): void {
    $this->seed(DemoSeeder::class);
    $this->seed(DemoSeeder::class);

    expect(Division::count())->toBeGreaterThanOrEqual(6)
        ->and(Program::count())->toBeGreaterThanOrEqual(6)
        ->and(Service::count())->toBeGreaterThanOrEqual(6)
        ->and(Costume::count())->toBeGreaterThanOrEqual(8)
        ->and(Article::where('is_published', true)->count())->toBeGreaterThanOrEqual(5)
        ->and(Event::where('event_date', '>=', now()->toDateString())->count())->toBeGreaterThanOrEqual(5)
        ->and(Schedule::count())->toBeGreaterThanOrEqual(7)
        ->and(Staff::count())->toBeGreaterThanOrEqual(12)
        ->and(MemberRegistration::count())->toBeGreaterThanOrEqual(12)
        ->and(Achievement::count())->toBeGreaterThanOrEqual(6)
        ->and(Gallery::count())->toBeGreaterThanOrEqual(6)
        ->and(Attendance::count())->toBeGreaterThanOrEqual(5)
        ->and(Inbox::count())->toBeGreaterThanOrEqual(5);
});
