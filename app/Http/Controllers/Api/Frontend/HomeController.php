<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\HomeService;
use App\Http\Resources\Frontend\ServiceResource;
use App\Http\Resources\Frontend\IndustryResource;
use App\Http\Resources\Frontend\AchievementResource;
use App\Http\Resources\Frontend\InvestmentOpportunityResource;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    protected HomeService $homeService;

    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }

    /**
     * Get all home page data
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $data = $this->homeService->getHomePageData();

            return response()->json([
                'success' => true,
                'data' => [
                    'about' => $data['about'],
                    'hero' => $this->homeService->getHeroData(),
                    'services' => ServiceResource::collection($data['services']),
                    'industries' => IndustryResource::collection($data['industries']),
                    'achievements' => AchievementResource::collection($data['achievements']),
                    'investment_opportunities' => InvestmentOpportunityResource::collection($data['investment_opportunities']),
                    'statistics' => $data['statistics'],
                    'why_choose_us' => $this->homeService->getWhyChooseUsData(),
                    'contact_cta' => $this->homeService->getContactCtaData(),
                ],
                'message' => 'Home page data retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve home page data',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get hero section data only
     *
     * @return JsonResponse
     */
    public function hero(): JsonResponse
    {
        try {
            $data = $this->homeService->getHeroData();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Hero section data retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve hero section data',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get about section data
     *
     * @return JsonResponse
     */
    public function about(): JsonResponse
    {
        try {
            $data = $this->homeService->getAboutData();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'About section data retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve about section data',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get featured services
     *
     * @return JsonResponse
     */
    public function services(): JsonResponse
    {
        try {
            $services = $this->homeService->getFeaturedServices();

            return response()->json([
                'success' => true,
                'data' => ServiceResource::collection($services),
                'message' => 'Featured services retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve featured services',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get active industries
     *
     * @return JsonResponse
     */
    public function industries(): JsonResponse
    {
        try {
            $industries = $this->homeService->getActiveIndustries();

            return response()->json([
                'success' => true,
                'data' => IndustryResource::collection($industries),
                'message' => 'Industries retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve industries',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get latest achievements
     *
     * @return JsonResponse
     */
    public function achievements(): JsonResponse
    {
        try {
            $achievements = $this->homeService->getLatestAchievements();

            return response()->json([
                'success' => true,
                'data' => AchievementResource::collection($achievements),
                'message' => 'Achievements retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve achievements',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get featured investment opportunities
     *
     * @return JsonResponse
     */
    public function investmentOpportunities(): JsonResponse
    {
        try {
            $opportunities = $this->homeService->getFeaturedOpportunities();

            return response()->json([
                'success' => true,
                'data' => InvestmentOpportunityResource::collection($opportunities),
                'message' => 'Investment opportunities retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve investment opportunities',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get statistics
     *
     * @return JsonResponse
     */
    public function statistics(): JsonResponse
    {
        try {
            $statistics = $this->homeService->getStatistics();

            return response()->json([
                'success' => true,
                'data' => $statistics,
                'message' => 'Statistics retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve statistics',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get why choose us data
     *
     * @return JsonResponse
     */
    public function whyChooseUs(): JsonResponse
    {
        try {
            $data = $this->homeService->getWhyChooseUsData();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Why choose us data retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve why choose us data',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
