<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\ContactController;

// Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Company Info
    Route::get('/company-info', [App\Http\Controllers\Admin\CompanyInfoController::class, 'index'])->name('company-info.index');
    Route::get('/company-info/edit', [App\Http\Controllers\Admin\CompanyInfoController::class, 'edit'])->name('company-info.edit');
    Route::put('/company-info', [App\Http\Controllers\Admin\CompanyInfoController::class, 'update'])->name('company-info.update');

    // Services
    Route::resource('services', App\Http\Controllers\Admin\ServiceController::class);

    // Categories
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);

    // Projects
    Route::resource('projects', App\Http\Controllers\Admin\ProjectController::class);

    // Contact Messages
    Route::resource('contact-messages', App\Http\Controllers\Admin\ContactMessageController::class);

    // Statistics
    Route::resource('statistics', App\Http\Controllers\Admin\StatisticController::class);

    // Testimonials
    Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class);

    // Partners
    Route::resource('partners', App\Http\Controllers\Admin\PartnerController::class);

    // Profile
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    // Help
    Route::get('/help', [App\Http\Controllers\Admin\DashboardController::class, 'help'])->name('help');

    // Notifications API
    Route::get('/notifications/unread', [App\Http\Controllers\Admin\NotificationController::class, 'getUnreadNotifications'])->name('notifications.unread');

    // Cache Management API - Commented out as CacheController doesn't exist
    // Route::post('/cache/clear/{type}', [App\Http\Controllers\Admin\CacheController::class, 'clear'])->name('cache.clear');
});
