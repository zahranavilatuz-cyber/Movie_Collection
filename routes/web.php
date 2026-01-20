<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\UserFilmController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserActorController;
use App\Http\Controllers\User\DiscussionController;
use App\Http\Controllers\Admin\MessageModerationController;

/*
|--------------------------------------------------------------------------
| PUBLIC (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [UserHomeController::class, 'index'])->name('public.home');

// Detail film (public)
Route::get('/films/{film}', [UserFilmController::class, 'show'])->name('public.films.show');

// ✅ Detail actor (public)
Route::get('/actors/{actor}', [UserActorController::class, 'show'])->name('public.actors.show');

// Country & Genre (public)
Route::get('/country', [CountryController::class, 'index'])->name('public.country.index');
Route::get('/genre', [GenreController::class, 'index'])->name('public.genre.index');

/*
|--------------------------------------------------------------------------
| AUTH (Breeze / Fortify / auth routes)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| PROFILE (semua yang login boleh)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (wajib login + admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('films', FilmController::class);
        Route::resource('actors', ActorController::class);

        // ❌ Route delete pesan di sini DIHAPUS, karena sekarang pakai route global di bawah
        // Route::delete('/messages/{message}', [MessageModerationController::class, 'destroy'])
        //     ->name('messages.destroy');
    });

/*
|--------------------------------------------------------------------------
| USER AREA (wajib login + bukan admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/home', [UserHomeController::class, 'index'])->name('home');

        // Film favorit (paling sering dibuka)
        Route::get('/favorites', [UserFilmController::class, 'favorites'])->name('favorites');

        // Discussions
        Route::get('/discussions', [DiscussionController::class, 'index'])->name('discussions.recent');
        Route::post('/discussions/messages', [DiscussionController::class, 'store'])->name('discussions.messages.store');
        Route::get('/discussions/messages/fetch', [DiscussionController::class, 'fetch'])->name('discussions.messages.fetch');
    });

/*
|--------------------------------------------------------------------------
| MESSAGE DELETE (boleh untuk semua yang login: admin & user)
|--------------------------------------------------------------------------
|
| - Dipakai oleh tombol ✕ di chat (Blade)
| - Hanya admin atau pemilik pesan yang benar-benar boleh hapus
|   (dicek di controller)
|
*/
Route::delete('/messages/{message}', [MessageModerationController::class, 'destroy'])
    ->name('messages.destroy')
    ->middleware('auth');
