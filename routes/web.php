<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');
// Language Switcher
Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('locale');

Route::get('/industries', [\App\Http\Controllers\Frontend\IndustryController::class, 'index'])->name('industries');

Route::get('/achievements', [\App\Http\Controllers\Frontend\AchievementController::class, 'index'])->name('achievements');
Route::get('/investments', [\App\Http\Controllers\Frontend\InvestmentController::class, 'index'])->name('investments');
Route::get('/knowledge-center', [\App\Http\Controllers\Frontend\KnowledgeCenterController::class, 'index'])->name('knowledge-center');
Route::get('/knowledge-center/{slug}', [\App\Http\Controllers\Frontend\KnowledgeCenterController::class, 'show'])->name('knowledge-center.show');
Route::get('/knowledge-center/{slug}/download', [\App\Http\Controllers\Frontend\KnowledgeCenterController::class, 'download'])->name('knowledge-center.download');
Route::get('/faq', [\App\Http\Controllers\Frontend\FaqController::class, 'index'])->name('faq');

Route::get('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'submit'])->name('contact.submit');
Route::post('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'submit'])->name('contact.submit');
Route::post('/investment-request', [\App\Http\Controllers\Frontend\InvestmentRequestController::class, 'store'])->name('investment.request.store');
Route::get('/request-quote', [\App\Http\Controllers\Frontend\QuoteRequestController::class, 'create'])->name('quote.request');
Route::post('/request-quote', [\App\Http\Controllers\Frontend\QuoteRequestController::class, 'store']);

Route::get('/services/iso-training', [\App\Http\Controllers\Frontend\IsoTrainingController::class, 'index'])->name('services.iso');
Route::get('/services/iso-training/{category}', [\App\Http\Controllers\Frontend\IsoTrainingController::class, 'show'])->name('services.iso.category');

// Service Pages
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/audit', function () {
        return view('services.audit');
    })->name('audit');

    Route::get('/tax', function () {
        return view('services.tax');
    })->name('tax');

    Route::get('/corporate', function () {
        return view('services.corporate');
    })->name('corporate');

    Route::get('/advisory', function () {
        return view('services.advisory');
    })->name('advisory');

    Route::get('/legal', function () {
        return view('services.legal');
    })->name('legal');

    Route::get('/advanced', function () {
        return view('services.advanced');
    })->name('advanced');
});

// Admin Panel Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/users', function () {
        return view('admin.users');
    })->name('users');

    Route::get('/services', function () {
        return view('admin.services');
    })->name('services');

    Route::get('/messages', function () {
        return view('admin.messages');
    })->name('messages');

    Route::get('/settings', function () {
        return view('admin.settings');
    })->name('settings');

    // Knowledge Center Management
    Route::resource('knowledge-center', \App\Http\Controllers\Admin\KnowledgeCenterController::class)->parameters([
        'knowledge-center' => 'article'
    ]);
    Route::post('/knowledge-center/{article}/toggle-publish', [\App\Http\Controllers\Admin\KnowledgeCenterController::class, 'togglePublish'])->name('knowledge-center.toggle-publish');
    Route::post('/knowledge-center/{article}/toggle-featured', [\App\Http\Controllers\Admin\KnowledgeCenterController::class, 'toggleFeatured'])->name('knowledge-center.toggle-featured');
    Route::post('/knowledge-center/{article}/delete-file', [\App\Http\Controllers\Admin\KnowledgeCenterController::class, 'deleteFile'])->name('knowledge-center.delete-file');
});

// Redirect old dashboard route to new admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
