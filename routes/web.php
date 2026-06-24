<?php

use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileBrowseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Public marketing page, then everything behind authentication: browsing
| members, managing your own profile, and messaging. Route names are grouped
| by feature (browse.*, profile.*, conversations.*) so views can reference
| them stably.
|
*/

// Public landing page.
Route::view('/', 'welcome')->name('home');

Route::middleware('auth')->group(function () {
    // Signed-in overview.
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Discover other members.
    Route::get('/browse', [ProfileBrowseController::class, 'index'])->name('browse.index');
    Route::get('/members/{user}', [ProfileBrowseController::class, 'show'])->name('members.show');

    // Own account + dating profile.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/details', [ProfileController::class, 'updateDetails'])->name('profile.details.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Messaging.
    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/members/{user}/conversation', [ConversationController::class, 'store'])->name('conversations.start');

    // Posting a message is rate-limited to curb spam/abuse.
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('messages.store');
});

require __DIR__.'/auth.php';
