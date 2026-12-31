<?php

use App\Http\Controllers\AgentReadinessController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CostumeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaffController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])->name('article.show');

// Profil Routes
Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profil/selayang-pandang', [ProfileController::class, 'about'])->name('profile.about');
Route::get('/profil/struktur-organisasi', [ProfileController::class, 'structure'])->name('profile.structure');
Route::get('/profil/visi-misi', [ProfileController::class, 'visionMission'])->name('profile.vision-mission');
Route::get('/profil/sejarah', [ProfileController::class, 'history'])->name('profile.history');

// Program & Agenda
Route::get('/program', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/agenda', [ProgramController::class, 'agenda'])->name('programs.agenda');

// Pelayanan
Route::get('/pelayanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/pelayanan/sanggar-tari', [ServiceController::class, 'sanggarTari'])->name('services.sanggar-tari');
Route::get('/pelayanan/upacara-adat', [ServiceController::class, 'upacaraAdat'])->name('services.upacara-adat');
Route::get('/pelayanan/siraman', [ServiceController::class, 'siraman'])->name('services.siraman');
Route::get('/pelayanan/sisingaan', [ServiceController::class, 'sisingaan'])->name('services.sisingaan');
Route::get('/pelayanan/bintang-tamu', [ServiceController::class, 'bintangTamu'])->name('services.bintang-tamu');
Route::get('/pelayanan/makeup-tari', [ServiceController::class, 'makeupTari'])->name('services.makeup-tari');
Route::post('/pelayanan/makeup-tari/book', [ServiceController::class, 'bookMakeup'])
    ->middleware('throttle:10,1')
    ->name('services.makeup-tari.book');
Route::get('/sewa-kostum', [CostumeController::class, 'index'])->name('costumes.index');

// Data Nonoman
Route::get('/nonoman', [StaffController::class, 'index'])->name('staff.index');
Route::get('/nonoman/sanggar', [StaffController::class, 'sanggar'])->name('staff.sanggar');
Route::get('/nonoman/manajemen', [StaffController::class, 'manajemen'])->name('staff.manajemen');
Route::get('/nonoman/karyawan', [StaffController::class, 'karyawan'])->name('staff.karyawan');
Route::get('/nonoman/pelatih', [StaffController::class, 'pelatih'])->name('staff.pelatih');
Route::get('/nonoman/{staff}', [StaffController::class, 'show'])->whereNumber('staff')->name('staff.show');

Route::get('/daftar', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar', [RegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registration.store');

// About, Contact & Legal Trust Pages
Route::get('/about', [AgentReadinessController::class, 'about'])->name('about');
Route::get('/contact', [AgentReadinessController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [AgentReadinessController::class, 'privacy'])->name('privacy');
Route::get('/terms', [AgentReadinessController::class, 'terms'])->name('terms');

// Agent-Readiness Discovery & MCP Endpoints
Route::get('/sitemap.xml', [AgentReadinessController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [AgentReadinessController::class, 'llmsTxt'])->name('llms.txt');
Route::get('/.well-known/mcp/server-card.json', [AgentReadinessController::class, 'serverCard'])->name('mcp.server-card');
Route::post('/mcp', [AgentReadinessController::class, 'mcpEndpoint'])->name('mcp.endpoint');

Route::get('/lang/{locale}', function (Request $request, string $locale): RedirectResponse {
    $request->session()->put('locale', $locale);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', ['id', 'en'])->name('lang.switch');

// Progressive Web App (PWA)
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/pwa/icon/{variant}', [PwaController::class, 'icon'])
    ->whereIn('variant', ['192', '512', 'maskable', 'apple'])
    ->name('pwa.icon');
Route::get('/offline', [PwaController::class, 'offline'])->name('pwa.offline');
