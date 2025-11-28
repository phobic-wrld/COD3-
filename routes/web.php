<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Models\Blog;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $latestPosts = Blog::latest()->take(3)->get();
    return view('frontend.home', compact('latestPosts'));
})->name('home');

Route::view('/about', 'frontend.about')->name('about');
Route::view('/contact', 'frontend.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('client.dashboard');
})->name('dashboard');

Route::get('/client/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:client'])
    ->name('client.dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    });

/*
|--------------------------------------------------------------------------
| BLOG ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::view('/personal', 'blog.personal')->name('personal');
    Route::view('/travel', 'blog.travel')->name('travel');
    Route::view('/tech', 'blog.tech')->name('tech');
    Route::view('/lifestyle', 'blog.lifestyle')->name('lifestyle');
    Route::view('/anime', 'blog.anime')->name('anime');
    Route::view('/cars', 'blog.cars')->name('cars');
    Route::view('/premium', 'blog.premium')->name('premium');
    Route::get('/{blog}', [BlogController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Display Profile (Handles both .edit and .show to prevent errors)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile-view', [ProfileController::class, 'edit'])->name('profile.show'); 
    
    // Update Profile Info
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Delete Account
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Update Profile Photo (FIXED: This was missing)
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update-photo');
});

/*
|--------------------------------------------------------------------------
| STRIPE PAYMENT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/stripe/checkout/{blog}', [PaymentController::class, 'checkout'])
        ->name('stripe.checkout');
});

Route::get('/payment/success', [PaymentController::class, 'success'])
    ->name('payment.success');

Route::get('/payment/cancel', [PaymentController::class, 'cancel'])
    ->name('payment.cancel');

// Webhook (CSRF Exempt)
Route::post('/webhook/stripe', [PaymentController::class, 'webhook'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->name('stripe.webhook');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';