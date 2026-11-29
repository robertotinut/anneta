<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

// Subdomain Routing for demo.anneta.cloud
Route::domain('demo.'.config('anneta.website', 'anneta.cloud'))->group(function () {
    Route::get('/', [DemoController::class, 'index'])->name('subdomain.demo');
});

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/demo', [DemoController::class, 'index'])->name('demo');

Route::get('/sitemap.xml', function () {
    return response(file_get_contents(public_path('sitemap.xml')), 200, [
        'Content-Type' => 'application/xml',
    ]);
});

Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::post('/inquiry', [ContactController::class, 'store'])->name('inquiry.store');

// Fallback login redirect for auth middleware
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Admin Monitoring Portal
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Auth
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated Admin
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', function () {
            return redirect()->route('admin.inquiries.index');
        });

        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/inquiries/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
    });
});
