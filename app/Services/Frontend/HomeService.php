<?php

namespace App\Services\Frontend;

use App\Models\Service;
use App\Models\Industry;
use App\Models\Achievement;
use App\Models\InvestmentOpportunity;
use App\Models\Setting;
use Illuminate\Support\Collection;

class HomeService
{
    /**
     * Get all home page data
     *
     * @return array
     */
    public function getHomePageData(): array
    {
        return [
            'about' => $this->getAboutData(),
            'services' => $this->getFeaturedServices(),
            'industries' => $this->getActiveIndustries(),
            'achievements' => $this->getLatestAchievements(),
            'investment_opportunities' => $this->getFeaturedOpportunities(),
            'statistics' => $this->getStatistics(),
        ];
    }

    /**
     * Get about office data (vision, mission, intro)
     *
     * @return array
     */
    public function getAboutData(): array
    {
        $settings = Setting::whereIn('key', [
            'office_intro',
            'office_vision',
            'office_mission',
            'office_values',
            'office_name',
            'office_tagline'
        ])->pluck('value', 'key');

        return [
            'name' => $settings->get('office_name', 'مكتب عناني للتدقيق والمراجعة'),
            'tagline' => $settings->get('office_tagline', ''),
            'intro' => $settings->get('office_intro', ''),
            'vision' => $settings->get('office_vision', ''),
            'mission' => $settings->get('office_mission', ''),
            'values' => $settings->get('office_values', ''),
        ];
    }

    /**
     * Get featured services (main 6 services)
     *
     * @param int $limit
     * @return Collection
     */
    public function getFeaturedServices(int $limit = 6): Collection
    {
        return Service::where('is_active', true)
            ->where('is_featured', true)
            ->with(['media'])
            ->orderBy('display_order', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get active industries
     *
     * @param int $limit
     * @return Collection
     */
    public function getActiveIndustries(int $limit = 8): Collection
    {
        return Industry::where('is_active', true)
            ->with(['media'])
            ->orderBy('display_order', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get latest achievements
     *
     * @param int $limit
     * @return Collection
     */
    public function getLatestAchievements(int $limit = 6): Collection
    {
        return Achievement::where('is_active', true)
            ->where('is_featured', true)
            ->with(['media'])
            ->orderBy('achievement_date', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get featured investment opportunities
     *
     * @param int $limit
     * @return Collection
     */
    public function getFeaturedOpportunities(int $limit = 3): Collection
    {
        return InvestmentOpportunity::where('is_active', true)
            ->where('is_featured', true)
            ->with(['media'])
            ->orderBy('display_order', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get office statistics
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $settings = Setting::whereIn('key', [
            'stat_years_experience',
            'stat_clients_served',
            'stat_projects_completed',
            'stat_team_members',
            'stat_success_rate'
        ])->pluck('value', 'key');

        return [
            'years_experience' => (int) $settings->get('stat_years_experience', 0),
            'clients_served' => (int) $settings->get('stat_clients_served', 0),
            'projects_completed' => (int) $settings->get('stat_projects_completed', 0),
            'team_members' => (int) $settings->get('stat_team_members', 0),
            'success_rate' => (float) $settings->get('stat_success_rate', 0),
        ];
    }

    /**
     * Get hero section data
     *
     * @return array
     */
    public function getHeroData(): array
    {
        $settings = Setting::whereIn('key', [
            'hero_title',
            'hero_subtitle',
            'hero_description',
            'hero_cta_text',
            'hero_cta_link',
            'hero_video_url'
        ])->pluck('value', 'key');

        return [
            'title' => $settings->get('hero_title', ''),
            'subtitle' => $settings->get('hero_subtitle', ''),
            'description' => $settings->get('hero_description', ''),
            'cta_text' => $settings->get('hero_cta_text', 'تواصل معنا'),
            'cta_link' => $settings->get('hero_cta_link', '/contact'),
            'video_url' => $settings->get('hero_video_url', ''),
        ];
    }

    /**
     * Get why choose us data
     *
     * @return array
     */
    public function getWhyChooseUsData(): array
    {
        $settings = Setting::whereIn('key', [
            'why_choose_title',
            'why_choose_description',
            'why_choose_points'
        ])->pluck('value', 'key');

        $points = $settings->get('why_choose_points', '[]');
        $points = is_string($points) ? json_decode($points, true) : $points;

        return [
            'title' => $settings->get('why_choose_title', 'لماذا يختار العملاء مكتب عناني؟'),
            'description' => $settings->get('why_choose_description', ''),
            'points' => $points ?? [],
        ];
    }

    /**
     * Get contact CTA data
     *
     * @return array
     */
    public function getContactCtaData(): array
    {
        $settings = Setting::whereIn('key', [
            'contact_cta_title',
            'contact_cta_description',
            'contact_phone',
            'contact_email',
            'contact_whatsapp'
        ])->pluck('value', 'key');

        return [
            'title' => $settings->get('contact_cta_title', 'دعوة للتواصل'),
            'description' => $settings->get('contact_cta_description', ''),
            'phone' => $settings->get('contact_phone', ''),
            'email' => $settings->get('contact_email', ''),
            'whatsapp' => $settings->get('contact_whatsapp', ''),
        ];
    }
}
