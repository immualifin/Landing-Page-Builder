<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public landing pages
Route::get('/p/{slug}', [PublicController::class , 'show'])->name('landing.show');
Route::post('/p/{slug}/order', [PublicController::class , 'submitOrder'])->name('landing.order');
Route::get('/p/{slug}/thank-you', [PublicController::class , 'thankYou'])->name('landing.thanks');

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class , 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('landing-pages', LandingPageController::class);

            // Visual editor routes
            Route::get('landing-pages/{landing_page}/editor', [LandingPageController::class , 'editor'])
                ->name('landing-pages.editor');
            Route::post('landing-pages/{landing_page}/sections', [LandingPageController::class , 'saveSections'])
                ->name('landing-pages.save-sections');
            Route::post('landing-pages/{landing_page}/settings', [LandingPageController::class , 'saveSettings'])
                ->name('landing-pages.save-settings');
            Route::post('upload-image', [LandingPageController::class , 'uploadImage'])
                ->name('upload-image');
            Route::get('landing-pages/{landing_page}/export-html', [LandingPageController::class , 'exportHtml'])
                ->name('landing-pages.export-html');

            Route::resource('orders', OrderController::class)->only(['index', 'show']);
            Route::patch('orders/{order}/status', [OrderController::class , 'updateStatus'])
                ->name('orders.update-status');
        }
        );
    });

require __DIR__ . '/auth.php';