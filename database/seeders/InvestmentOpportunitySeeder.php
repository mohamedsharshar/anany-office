<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InvestmentOpportunity;
use Illuminate\Support\Str;

class InvestmentOpportunitySeeder extends Seeder
{
    public function run()
    {
        $opportunities = [
            [
                'title_en' => 'Tech Startup Fund',
                'title_ar' => 'صندوق الشركات الناشئة التقني',
                'description_en' => 'High growth potential in local SaaS.',
                'description_ar' => 'إمكانات نمو عالية في البرمجيات المحلية.',
                'featured_image' => null,
            ],
            [
                'title_en' => 'Real Estate Dev',
                'title_ar' => 'تطوير عقاري',
                'description_en' => 'Commercial complex in New Capital.',
                'description_ar' => 'مجمع تجاري في العاصمة الإدارية.',
                'featured_image' => null,
            ],
            [
                'title_en' => 'Agri-Business Expansion',
                'title_ar' => 'توسع الأعمال الزراعية',
                'description_en' => 'Export-oriented organic farming.',
                'description_ar' => 'زراعة عضوية موجهة للتصدير.',
                'featured_image' => null,
            ],
        ];

        foreach ($opportunities as $op) {
            InvestmentOpportunity::create(array_merge($op, [
                'slug' => Str::slug($op['title_en']),
                'is_active' => true,
                'is_featured' => true,
                'published_at' => now(),
            ]));
        }
    }
}
