<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Industry;
use App\Models\Achievement;
use App\Models\InvestmentOpportunity;
use App\Models\Article;
use App\Models\Faq;
use App\Models\ContactSubmission;
use App\Models\Newsletter;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    use ApiResponse;

    /**
     * Get dashboard analytics data
     */
    public function dashboard(): JsonResponse
    {
        try {
            $data = [
                'overview' => [
                    'total_services' => Service::count(),
                    'active_services' => Service::where('is_active', true)->count(),
                    'total_industries' => Industry::count(),
                    'active_industries' => Industry::where('is_active', true)->count(),
                    'total_achievements' => Achievement::count(),
                    'published_achievements' => Achievement::where('is_published', true)->count(),
                    'total_investments' => InvestmentOpportunity::count(),
                    'active_investments' => InvestmentOpportunity::where('is_active', true)->count(),
                    'total_articles' => Article::count(),
                    'published_articles' => Article::where('is_published', true)->count(),
                    'total_faqs' => Faq::count(),
                    'active_faqs' => Faq::where('is_active', true)->count(),
                    'total_users' => User::count(),
                    'active_users' => User::where('is_active', true)->count(),
                ],
                'recent_activity' => [
                    'new_contacts_today' => ContactSubmission::whereDate('created_at', today())->count(),
                    'new_contacts_week' => ContactSubmission::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                    'new_newsletters_today' => Newsletter::whereDate('created_at', today())->count(),
                    'new_newsletters_week' => Newsletter::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                ],
                'content_stats' => [
                    'featured_services' => Service::where('is_featured', true)->count(),
                    'featured_achievements' => Achievement::where('is_featured', true)->count(),
                    'featured_investments' => InvestmentOpportunity::where('is_featured', true)->count(),
                ],
                'recent_contacts' => ContactSubmission::latest()->limit(5)->get(['id', 'name', 'email', 'subject', 'created_at']),
                'recent_newsletters' => Newsletter::latest()->limit(5)->get(['id', 'email', 'created_at']),
            ];

            return $this->successResponse($data, 'Dashboard analytics retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve dashboard analytics: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
