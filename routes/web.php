<?php

use App\Http\Controllers\Admin\AdminActionLogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ClientAdminController;
use App\Http\Controllers\Admin\ContactMessageAdminController;
use App\Http\Controllers\Admin\ExportAdminController;
use App\Http\Controllers\Admin\PackageAdminController;
use App\Http\Controllers\Admin\ReviewAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Admin\TourRequestAdminController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientTourRequestController;
use App\Http\Controllers\Client\TourReviewController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TourRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    $supportedLocales = ['en', 'fr', 'vi', 'ar'];

    if (! in_array($locale, $supportedLocales, true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();
})->name('language.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::post('/tour-request', [TourRequestController::class, 'store'])
    ->middleware(['auth', 'verified', 'throttle:3,1'])
    ->name('tour-request.store');

Route::post('/reviews', [TourReviewController::class, 'store'])
    ->middleware(['auth', 'verified', 'throttle:5,1'])
    ->name('reviews.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('client.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

        Route::get('/requests/{tourRequest}/edit', [ClientTourRequestController::class, 'edit'])->name('requests.edit');
        Route::put('/requests/{tourRequest}', [ClientTourRequestController::class, 'update'])->name('requests.update');
        Route::delete('/requests/{tourRequest}', [ClientTourRequestController::class, 'destroy'])->name('requests.destroy');
    });

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/activity-logs', [AdminActionLogController::class, 'index'])->name('activity-logs.index');

        Route::get('/clients', [ClientAdminController::class, 'index'])->name('clients.index');
        Route::get('/clients/{user}', [ClientAdminController::class, 'show'])->name('clients.show');
        Route::patch('/clients/{user}', [ClientAdminController::class, 'update'])->name('clients.update');

        Route::get('/requests', [TourRequestAdminController::class, 'index'])->name('requests.index');
        Route::get('/requests/{tourRequest}', [TourRequestAdminController::class, 'show'])->name('requests.show');
        Route::patch('/requests/{tourRequest}', [TourRequestAdminController::class, 'update'])->name('requests.update');
        Route::delete('/requests/{tourRequest}', [TourRequestAdminController::class, 'destroy'])->name('requests.destroy');

        Route::get('/reviews', [ReviewAdminController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/create', [ReviewAdminController::class, 'create'])->name('reviews.create');
        Route::post('/reviews', [ReviewAdminController::class, 'store'])->name('reviews.store');
        Route::patch('/reviews/{tourReview}/approve', [ReviewAdminController::class, 'approve'])->name('reviews.approve');
        Route::patch('/reviews/{tourReview}/hide', [ReviewAdminController::class, 'hide'])->name('reviews.hide');
        Route::delete('/reviews/{tourReview}', [ReviewAdminController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/messages', [ContactMessageAdminController::class, 'index'])->name('messages.index');
        Route::get('/messages/{contactMessage}', [ContactMessageAdminController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{contactMessage}', [ContactMessageAdminController::class, 'update'])->name('messages.update');
        Route::patch('/messages/{contactMessage}/read', [ContactMessageAdminController::class, 'markAsRead'])->name('messages.read');
        Route::delete('/messages/{contactMessage}', [ContactMessageAdminController::class, 'destroy'])->name('messages.destroy');

        Route::patch('/services/{service}/toggle-active', [ServiceAdminController::class, 'toggleActive'])->name('services.toggle-active');
        Route::resource('services', ServiceAdminController::class)->except(['show']);

        Route::patch('/packages/{package}/toggle-active', [PackageAdminController::class, 'toggleActive'])->name('packages.toggle-active');
        Route::patch('/packages/{package}/toggle-featured', [PackageAdminController::class, 'toggleFeatured'])->name('packages.toggle-featured');
        Route::resource('packages', PackageAdminController::class)->except(['show']);

        Route::get('/exports/services', [ExportAdminController::class, 'services'])->name('exports.services');
        Route::get('/exports/packages', [ExportAdminController::class, 'packages'])->name('exports.packages');
        Route::get('/exports/requests', [ExportAdminController::class, 'requests'])->name('exports.requests');
        Route::get('/exports/clients', [ExportAdminController::class, 'clients'])->name('exports.clients');
        Route::get('/exports/activity-logs', [ExportAdminController::class, 'activityLogs'])->name('exports.activity-logs');
    });

require __DIR__ . '/auth.php';