<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ZohoController;
use Illuminate\Support\Facades\Route;

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Zoho CRM OAuth
Route::get('/zoho/connect', [ZohoController::class, 'redirect'])->name('zoho.connect');
Route::get('/zoho/callback', [ZohoController::class, 'callback'])->name('zoho.callback');
Route::get('/zoho/status', [ZohoController::class, 'status'])->name('zoho.status');

Route::get('/', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');
// Language Switcher
Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'ar'])) {
        session([
            'locale' => $locale,
            'locale_selected' => true,
        ]);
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
    Route::get('/audit', [\App\Http\Controllers\Frontend\ServiceController::class, 'audit'])->name('audit');
    Route::get('/tax', [\App\Http\Controllers\Frontend\ServiceController::class, 'tax'])->name('tax');
    Route::get('/corporate', [\App\Http\Controllers\Frontend\ServiceController::class, 'corporate'])->name('corporate');
    Route::get('/advisory', [\App\Http\Controllers\Frontend\ServiceController::class, 'advisory'])->name('advisory');
    Route::get('/legal', [\App\Http\Controllers\Frontend\ServiceController::class, 'legal'])->name('legal');
    Route::get('/advanced', [\App\Http\Controllers\Frontend\ServiceController::class, 'advanced'])->name('advanced');
});

// Admin Panel Routes
Route::middleware(['auth', 'admin.access', 'no-cache'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Users Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');

    // Services Management
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::post('/services/{service}/toggle-active', [\App\Http\Controllers\Admin\ServiceController::class, 'toggleActive'])->name('services.toggle-active');
    Route::post('/services/{service}/toggle-featured', [\App\Http\Controllers\Admin\ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
    Route::post('/services/update-order', [\App\Http\Controllers\Admin\ServiceController::class, 'updateOrder'])->name('services.update-order');

    // Messages Management
    Route::get('/messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{type}/{id}', [\App\Http\Controllers\Admin\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{type}/{id}/toggle-read', [\App\Http\Controllers\Admin\MessageController::class, 'toggleRead'])->name('messages.toggle-read');
    Route::delete('/messages/{type}/{id}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])->name('messages.destroy');
    Route::post('/messages/mark-all-read', [\App\Http\Controllers\Admin\MessageController::class, 'markAllRead'])->name('messages.mark-all-read');
    Route::delete('/messages/delete-all', [\App\Http\Controllers\Admin\MessageController::class, 'deleteAll'])->name('messages.delete-all');
    Route::get('/messages/unread-count', [\App\Http\Controllers\Admin\MessageController::class, 'getUnreadCount'])->name('messages.unread-count');
    Route::get('/messages/latest', [\App\Http\Controllers\Admin\MessageController::class, 'getLatestMessages'])->name('messages.latest');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Reports
    Route::get('/reports', function () {
        return view('admin.reports.index');
    })->name('reports.index');

    // Industries Management
    Route::resource('industries', \App\Http\Controllers\Admin\IndustryController::class);
    Route::post('/industries/{industry}/toggle-active', [\App\Http\Controllers\Admin\IndustryController::class, 'toggleActive'])->name('industries.toggle-active');

    // Achievements Management
    Route::resource('achievements', \App\Http\Controllers\Admin\AchievementController::class);
    Route::post('/achievements/{achievement}/toggle-publish', [\App\Http\Controllers\Admin\AchievementController::class, 'togglePublish'])->name('achievements.toggle-publish');
    Route::post('/achievements/{achievement}/toggle-featured', [\App\Http\Controllers\Admin\AchievementController::class, 'toggleFeatured'])->name('achievements.toggle-featured');

    // Admin Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Knowledge Center Management
    Route::resource('knowledge-center', \App\Http\Controllers\Admin\KnowledgeCenterController::class)->parameters([
        'knowledge-center' => 'article'
    ]);
    Route::post('/knowledge-center/{article}/toggle-publish', [\App\Http\Controllers\Admin\KnowledgeCenterController::class, 'togglePublish'])->name('knowledge-center.toggle-publish');
    Route::post('/knowledge-center/{article}/toggle-featured', [\App\Http\Controllers\Admin\KnowledgeCenterController::class, 'toggleFeatured'])->name('knowledge-center.toggle-featured');
    Route::post('/knowledge-center/{article}/delete-file', [\App\Http\Controllers\Admin\KnowledgeCenterController::class, 'deleteFile'])->name('knowledge-center.delete-file');

    // FAQs Management
    Route::resource('faqs', \App\Http\Controllers\Admin\FaqController::class);
    Route::post('/faqs/{faq}/toggle-active', [\App\Http\Controllers\Admin\FaqController::class, 'toggleActive'])->name('faqs.toggle-active');
});

// User Dashboard - redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    // If user has admin role, redirect to admin dashboard
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    
    // For regular users, show user dashboard or redirect to home
    return redirect()->route('home')->with('info', 'مرحباً بك! يمكنك تصفح خدماتنا.');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'no-cache'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
