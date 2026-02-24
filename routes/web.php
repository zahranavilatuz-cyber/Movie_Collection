<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\UserFilmController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserActorController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\User\DiscussionController;
use App\Http\Controllers\Admin\MessageModerationController;
use App\Http\Controllers\Admin\DiscussionModerationController;

// public home
Route::get('/', [UserHomeController::class, 'index'])->name('public.home');

// Detail film (public)
Route::get('/films/{film}', [UserFilmController::class, 'show'])->name('public.films.show');

// ✅ Detail actor (public)
Route::get('/actors', [UserActorController::class, 'index'])->name('public.actors.index');
Route::get('/actors/{actor}', [UserActorController::class, 'show'])->name('public.actors.show');

// Country & Genre (public)
Route::get('/country', [CountryController::class, 'index'])->name('public.country.index');
Route::get('/genre', [GenreController::class, 'index'])->name('public.genre.index');


require __DIR__ . '/auth.php';


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Chat management
        Route::get('/chat', [MessageModerationController::class, 'index'])->name('chat.index');
        Route::get('/chat/{userId}', [MessageModerationController::class, 'show'])->name('chat.show');
        Route::post('/chat/{userId}', [MessageModerationController::class, 'store'])->name('chat.store');
        Route::get('/chat/{userId}/fetch', [MessageModerationController::class, 'fetch'])->name('chat.fetch');

        // Discussion management
        Route::get('/discussions', [DiscussionModerationController::class, 'index'])->name('discussions.index');

        Route::resource('films', FilmController::class);
        Route::resource('actors', ActorController::class);
    });


Route::middleware(['auth', 'user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/home', [UserHomeController::class, 'index'])->name('home');

        // Film favorit (paling sering dibuka)
        Route::get('/favorites', [UserFilmController::class, 'favorites'])->name('favorites');

        // Chat with admin
        Route::get('/chat', [App\Http\Controllers\User\ChatController::class, 'index'])->name('chat');
        Route::post('/chat', [App\Http\Controllers\User\ChatController::class, 'store'])->name('chat.store');
        Route::get('/chat/fetch', [App\Http\Controllers\User\ChatController::class, 'fetch'])->name('chat.fetch');

        // Discussions
        Route::get('/discussions', [DiscussionController::class, 'index'])->name('discussions.recent');
        Route::post('/discussions/messages', [DiscussionController::class, 'store'])->name('discussions.messages.store');
        Route::get('/discussions/messages/fetch', [DiscussionController::class, 'fetch'])->name('discussions.messages.fetch');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

// delete message
Route::delete('/messages/{message}', [MessageModerationController::class, 'destroy'])
    ->name('messages.destroy')
    ->middleware('auth');

// delete discussion message
Route::delete('/discussions/messages/{message}', [DiscussionModerationController::class, 'destroy'])
    ->name('discussions.messages.destroy')
    ->middleware('auth');

// rating
Route::post('/films/{film}/rating', [RatingController::class, 'store'])
    ->name('films.rate')
    ->middleware('auth');

// komentar
Route::middleware('auth')->group(function () {
    Route::post('/films/{film}/comment', [CommentController::class, 'store'])
        ->name('films.comment');

    Route::delete('/comment/{comment}', [CommentController::class, 'destroy'])
        ->name('films.comment.delete');

    // like komentar
    Route::post('/comments/{comment}/like', [CommentController::class, 'like'])
        ->name('comments.like');
});

// profile
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('user.profile');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('user.profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('user.profile.destroy');

});
