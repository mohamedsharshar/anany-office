<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\ServiceController;

Route::prefix('admin')->name('api.admin.')->group(function () {
    // Auth
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(['auth:sanctum', 'admin.access'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('user', [AdminAuthController::class, 'user']);

        // Services Management
        Route::apiResource('services', ServiceController::class);

        // Industries
        Route::apiResource('industries', \App\Http\Controllers\Api\Admin\IndustryController::class);

        // Achievements
        Route::apiResource('achievements', \App\Http\Controllers\Api\Admin\AchievementController::class);

        // Pages
        Route::apiResource('pages', \App\Http\Controllers\Api\Admin\PageController::class);

        // Articles (Knowledge Center)
        Route::apiResource('articles', \App\Http\Controllers\Api\Admin\ArticleController::class);

        // FAQs
        Route::apiResource('faqs', \App\Http\Controllers\Api\Admin\FaqController::class);

        // Investment Opportunities
        Route::apiResource('investment-opportunities', \App\Http\Controllers\Api\Admin\InvestmentOpportunityController::class);

        // Team
        Route::apiResource('team-members', \App\Http\Controllers\Api\Admin\TeamMemberController::class);

        // ISO Standards
        Route::apiResource('iso-standards', \App\Http\Controllers\Api\Admin\IsoStandardController::class);

        // Contact Submissions
        Route::get('contact-submissions', [\App\Http\Controllers\Api\Admin\ContactSubmissionController::class, 'index']);
        Route::get('contact-submissions/{id}', [\App\Http\Controllers\Api\Admin\ContactSubmissionController::class, 'show']);
        Route::put('contact-submissions/{id}/mark-read', [\App\Http\Controllers\Api\Admin\ContactSubmissionController::class, 'markRead']);
        Route::put('contact-submissions/{id}/respond', [\App\Http\Controllers\Api\Admin\ContactSubmissionController::class, 'respond']);

        // Newsletters
        Route::apiResource('newsletters', \App\Http\Controllers\Api\Admin\NewsletterController::class)->only(['index', 'destroy']);

        // Settings
        Route::get('settings', [\App\Http\Controllers\Api\Admin\SettingController::class, 'index']);
        Route::post('settings', [\App\Http\Controllers\Api\Admin\SettingController::class, 'update']);

        // Analytics
        Route::get('analytics/dashboard', [\App\Http\Controllers\Api\Admin\AnalyticsController::class, 'dashboard']);
    });
});

// Frontend Routes
Route::prefix('frontend')->name('api.frontend.')->group(function () {
    // Home Page
    Route::get('home', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'index']);
    Route::get('home/hero', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'hero']);
    Route::get('home/about', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'about']);
    Route::get('home/services', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'services']);
    Route::get('home/industries', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'industries']);
    Route::get('home/achievements', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'achievements']);
    Route::get('home/investment-opportunities', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'investmentOpportunities']);
    Route::get('home/statistics', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'statistics']);
    Route::get('home/why-choose-us', [\App\Http\Controllers\Api\Frontend\HomeController::class, 'whyChooseUs']);

    // Public Contact Forms (No Auth Required)
    Route::post('contact', [\App\Http\Controllers\Api\Frontend\ContactController::class, 'store']);
    Route::post('quote-request', [\App\Http\Controllers\Api\Frontend\QuoteRequestController::class, 'store']);
    Route::post('investment-request', [\App\Http\Controllers\Api\Frontend\InvestmentRequestController::class, 'store']);
    Route::post('newsletter', [\App\Http\Controllers\Api\Frontend\NewsletterController::class, 'store']);
});
