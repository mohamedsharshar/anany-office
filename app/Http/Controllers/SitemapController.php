<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Industry;
use App\Models\Article;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect();

        // Static pages
        $staticPages = [
            ['url' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['url' => url('/about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => url('/faq'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => url('/industries'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => url('/achievements'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['url' => url('/investments'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['url' => url('/knowledge-center'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['url' => url('/request-quote'), 'priority' => '0.9', 'changefreq' => 'monthly'],
        ];

        foreach ($staticPages as $page) {
            $urls->push($page);
        }

        // Service pages
        $servicePages = [
            'audit',
            'tax',
            'corporate',
            'advisory',
            'legal',
            'advanced',
            'iso-training'
        ];
        foreach ($servicePages as $service) {
            $urls->push([
                'url' => url("/services/{$service}"),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ]);
        }

        // ISO Categories
        $isoCategories = [
            'quality',
            'environment',
            'health_safety',
            'food_agriculture',
            'cybersecurity',
            'innovation',
            'ai',
            'space'
        ];
        foreach ($isoCategories as $category) {
            $urls->push([
                'url' => url("/services/iso-training/{$category}"),
                'priority' => '0.7',
                'changefreq' => 'weekly',
            ]);
        }

        // Dynamic content from database
        try {
            // Services
            $services = Service::where('is_active', true)->get();
            foreach ($services as $service) {
                $urls->push([
                    'url' => url("/services/{$service->slug}"),
                    'priority' => '0.8',
                    'changefreq' => 'weekly',
                    'lastmod' => $service->updated_at->toW3cString(),
                ]);
            }
        } catch (\Exception $e) {
            // Table might not exist
        }

        try {
            // Industries
            $industries = Industry::where('is_active', true)->get();
            foreach ($industries as $industry) {
                $urls->push([
                    'url' => url("/industries/{$industry->slug}"),
                    'priority' => '0.7',
                    'changefreq' => 'weekly',
                    'lastmod' => $industry->updated_at->toW3cString(),
                ]);
            }
        } catch (\Exception $e) {
            // Table might not exist
        }

        try {
            // Knowledge Center Articles
            $articles = Article::where('is_published', true)->get();
            foreach ($articles as $article) {
                $urls->push([
                    'url' => url("/knowledge-center/{$article->slug}"),
                    'priority' => '0.6',
                    'changefreq' => 'monthly',
                    'lastmod' => $article->updated_at->toW3cString(),
                ]);
            }
        } catch (\Exception $e) {
            // Table might not exist
        }

        $content = view('sitemap', ['urls' => $urls])->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}
