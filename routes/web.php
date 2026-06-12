<?php

use App\Http\Controllers\Admin\TourRequestAdminController;
use App\Http\Controllers\Client\TourReviewController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TourRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    $supportedLocales = ['en', 'fr', 'fil', 'ar'];

    if (! in_array($locale, $supportedLocales, true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return back();
})->name('language.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::post('/tour-request', [TourRequestController::class, 'store'])
    ->name('tour-request.store');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
        Route::get('/requests/{tourRequest}', [TourRequestAdminController::class, 'show'])
    ->name('requests.show');

Route::patch('/requests/{tourRequest}', [TourRequestAdminController::class, 'update'])
    ->name('requests.update');
    }

    return redirect()->route('client.dashboard');
    Route::post('/reviews', [TourReviewController::class, 'store'])
    ->name('reviews.store');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/reviews', [TourReviewController::class, 'store'])
            ->name('reviews.store');
    });


Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/requests/{tourRequest}', [TourRequestAdminController::class, 'show'])
            ->name('requests.show');

        Route::patch('/requests/{tourRequest}', [TourRequestAdminController::class, 'update'])
            ->name('requests.update');
    });

require __DIR__.'/auth.php';