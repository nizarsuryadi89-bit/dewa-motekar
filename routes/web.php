<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CostumeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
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
Route::get('/pelayanan/bintang-tamu', [ServiceController::class, 'bintangTamu'])->name('services.bintang-tamu');
Route::get('/pelayanan/upacara-adat', [ServiceController::class, 'upacaraAdat'])->name('services.upacara-adat');
Route::get('/pelayanan/sanggar-tari', [ServiceController::class, 'sanggarTari'])->name('services.sanggar-tari');
Route::get('/sewa-kostum', [CostumeController::class, 'index'])->name('costumes.index');

// Data Nonoman
Route::get('/nonoman', [StaffController::class, 'index'])->name('staff.index');
Route::get('/nonoman/sanggar', [StaffController::class, 'sanggar'])->name('staff.sanggar');
Route::get('/nonoman/manajemen', [StaffController::class, 'manajemen'])->name('staff.manajemen');
Route::get('/nonoman/karyawan', [StaffController::class, 'karyawan'])->name('staff.karyawan');

Route::get('/daftar', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar', [RegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registration.store');

Route::get('/lang/{locale}', function (Request $request, string $locale): RedirectResponse {
    $request->session()->put('locale', $locale);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', ['id', 'en'])->name('lang.switch');
