
<?php

use Illuminate\Support\Facades\Route;
use App\Models\BirthdaySlide;
use App\Models\BirthdayFriend;
use App\Models\BirthdayClosing;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BirthdaySlideController;
use App\Http\Controllers\BirthdayFriendController;
use App\Http\Controllers\BirthdayClosingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/birthday', function () {
    return view('birthday');
});

// PUBLIC BIRTHDAY ARCHIVE
Route::get('/archive', function () {
    $slides = BirthdaySlide::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    $friends = BirthdayFriend::where('is_active', true)
        ->orderBy('rank')
        ->get();

    $closing = BirthdayClosing::first();

    return view('archive', compact('slides', 'friends', 'closing'));
})->name('birthday.archive');

// ADMIN LOGIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// ADMIN AREA
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::resource('/admin/slides', BirthdaySlideController::class)
        ->except(['show'])
        ->names('admin.slides');

    Route::resource('/admin/friends', BirthdayFriendController::class)
        ->except(['show'])
        ->names('admin.friends');

    // CLOSING SLIDE
    Route::get('/admin/closing', [BirthdayClosingController::class, 'edit'])
        ->name('admin.closing.edit');

    Route::put('/admin/closing', [BirthdayClosingController::class, 'update'])
        ->name('admin.closing.update');
});
