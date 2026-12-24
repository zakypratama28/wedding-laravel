<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\InvitationController as AdminInvitation;
use App\Http\Controllers\Admin\PixelGameController as AdminPixelGameController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard\AqiqahGuestController;
use App\Http\Controllers\Dashboard\AqiqahInvitationController;
use App\Http\Controllers\Dashboard\GuestController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\InvitationController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\RsvpController;
use App\Http\Controllers\PixelGameController;
use App\Http\Controllers\PublicAqiqahController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ── Public Routes ──────────────────────────────────────────────────────────
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/templates', [PublicController::class, 'templates'])->name('templates');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');

// Aqiqah invitation routes (modul terpisah dari pernikahan)
Route::get('/undangan-aqiqah', [PublicAqiqahController::class, 'landing'])->name('aqiqah.landing');
Route::get('/undangan-aqiqah/template', [PublicAqiqahController::class, 'templates'])->name('aqiqah.templates');
Route::get('/demo/aqiqah/{template}', [PublicAqiqahController::class, 'demo'])->name('aqiqah.demo');
Route::get('/a/{code}', [PublicAqiqahController::class, 'showInvitation'])->name('aqiqah.show');
Route::post('/a/{code}/rsvp', [PublicAqiqahController::class, 'rsvp'])->name('aqiqah.rsvp')->middleware('throttle:rsvp');
Route::post('/a/{code}/wish', [PublicAqiqahController::class, 'submitWish'])->name('aqiqah.wish')->middleware('throttle:wish');

// ── Live Invitation Routes ────────────────────────────────────────────────
Route::get('/demo/floral-romance', [PublicController::class, 'legacyDemo']);
Route::get('/demo/batak-heritage', [PublicController::class, 'legacyDemo']);
Route::get('/demo/modern-geometric', [PublicController::class, 'legacyModernGeometric']);
Route::get('/demo/timeless-snapshot', [PublicController::class, 'legacyTimelessSnapshot']);
Route::get('/demo/minimalist-white', [PublicController::class, 'legacyMinimalistWhite']);
Route::get('/demo/navy-elegance', [PublicController::class, 'legacyNavyElegance']);
Route::get('/demo/sage-green', [PublicController::class, 'legacySageGreen']);
Route::get('/demo/{template}', [PublicController::class, 'demo'])->name('invitation.demo');
Route::get('/v/{code}', [PublicController::class, 'showInvitation'])->name('invitation.show');
Route::post('/v/{code}/rsvp', [PublicController::class, 'submitRsvp'])->name('invitation.rsvp')->middleware('throttle:rsvp');
Route::post('/v/{code}/wish', [PublicController::class, 'submitWish'])->name('invitation.wish')->middleware('throttle:wish');
Route::get('/v/{code}/game/state', [PixelGameController::class, 'state'])->name('game.state')->middleware('throttle:60,1');
Route::post('/v/{code}/game/spin', [PixelGameController::class, 'spin'])->name('game.spin')->middleware('throttle:20,1');

// ── Auth Routes ────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class,    'showForm'])->name('login');
    Route::post('/login', [LoginController::class,    'login'])->middleware('throttle:login');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:register');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Email Verification ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/verify-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/verify-email', [EmailVerificationController::class, 'verify'])->middleware('throttle:6,1')->name('verification.verify');
    Route::post('/verify-email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:3,1')->name('verification.resend');
});

// ── Customer Dashboard ─────────────────────────────────────────────────────
Route::middleware(['auth', 'customer', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {

    Route::get('/', [HomeController::class,       'index'])->name('index');

    // Invitations
    Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');
    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
    Route::get('/invitations/{invitation}/edit', [InvitationController::class, 'edit'])->name('invitations.edit');
    Route::put('/invitations/{invitation}', [InvitationController::class, 'update'])->name('invitations.update');
    Route::delete('/invitations/{invitation}', [InvitationController::class, 'destroy'])->name('invitations.destroy');

    // Aqiqah Invitations
    Route::prefix('aqiqah')->name('aqiqah.')->group(function () {
        Route::get('/', [AqiqahInvitationController::class, 'index'])->name('index');
        Route::get('/create', [AqiqahInvitationController::class, 'create'])->name('create');
        Route::post('/', [AqiqahInvitationController::class, 'store'])->name('store');
        Route::get('/{aqiqah}/edit', [AqiqahInvitationController::class, 'edit'])->name('edit');
        Route::put('/{aqiqah}', [AqiqahInvitationController::class, 'update'])->name('update');
        Route::delete('/{aqiqah}', [AqiqahInvitationController::class, 'destroy'])->name('destroy');

        Route::get('/{aqiqah}/guests', [AqiqahGuestController::class, 'index'])->name('guests.index');
        Route::post('/{aqiqah}/guests', [AqiqahGuestController::class, 'store'])->name('guests.store');
        Route::put('/{aqiqah}/guests/{guest}', [AqiqahGuestController::class, 'update'])->name('guests.update');
    });

    // Guests
    Route::get('/invitations/{invitation}/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::post('/invitations/{invitation}/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::put('/invitations/{invitation}/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // RSVP
    Route::get('/rsvp', [RsvpController::class,       'index'])->name('rsvp.index');
    Route::put('/rsvp/{guest}', [RsvpController::class,       'update'])->name('rsvp.update');
});

// ── Admin Panel ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Invitations
    Route::get('/invitations', [AdminInvitation::class, 'index'])->name('invitations.index');
    Route::get('/invitations/{invitation}', [AdminInvitation::class, 'show'])->name('invitations.show');
    Route::delete('/invitations/{invitation}', [AdminInvitation::class, 'destroy'])->name('invitations.destroy');

    // Themes
    Route::get('/themes', [ThemeController::class, 'index'])->name('themes.index');
    Route::get('/themes/create', [ThemeController::class, 'create'])->name('themes.create');
    Route::post('/themes', [ThemeController::class, 'store'])->name('themes.store');
    Route::get('/themes/{theme}/edit', [ThemeController::class, 'edit'])->name('themes.edit');
    Route::put('/themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
    Route::delete('/themes/{theme}', [ThemeController::class, 'destroy'])->name('themes.destroy');

    // Game Pixel: stok hadiah, token tamu, klaim
    Route::prefix('game')->name('game.')->group(function () {
        Route::get('/', [AdminPixelGameController::class, 'index'])->name('index');
        Route::post('/prizes', [AdminPixelGameController::class, 'storePrize'])->name('prizes.store');
        Route::put('/prizes/{prize}', [AdminPixelGameController::class, 'updatePrize'])->name('prizes.update');
        Route::delete('/prizes/{prize}', [AdminPixelGameController::class, 'destroyPrize'])->name('prizes.destroy');
        Route::post('/tokens', [AdminPixelGameController::class, 'storeToken'])->name('tokens.store');
        Route::post('/tokens/{token}/claim', [AdminPixelGameController::class, 'toggleClaim'])->name('tokens.claim');
        Route::delete('/tokens/{token}', [AdminPixelGameController::class, 'destroyToken'])->name('tokens.destroy');
    });

    Route::get('/ai/playground', [AIController::class, 'playground'])->name('ai.playground');
    Route::post('/ai/chat', [AIController::class, 'chat'])->name('ai.chat');
});
