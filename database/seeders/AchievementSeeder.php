<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Achievement;

class AchievementSeeder extends Seeder
{
    public function run()
    {
        // 1. Audit Projects
        Achievement::create([
            'title_en' => 'Major Engineering Group',
            'title_ar' => 'مجموعة هندسية كبرى',
            'type' => 'audit', // Using plain string type for now as controller handles it
            'description_en' => 'Full financial audit ...',
            'description_ar' => 'تدقيق مالي شامل ...',
            'results_en' => 'Unqualified Opinion',
            'results_ar' => 'رأي نظيف',
            'order' => 1,
            'is_published' => true,
        ]);
        Achievement::create([
            'title_en' => 'Leading Retail Chain',
            'title_ar' => 'سلسلة تجزئة رائدة',
            'type' => 'audit',
            'description_en' => 'Internal control review ...',
            'description_ar' => 'مراجعة الرقابة الداخلية ...',
            'results_en' => 'Margin Improvement',
            'results_ar' => 'تحسين الهامش',
            'order' => 2,
            'is_published' => true,
        ]);
        Achievement::create([
            'title_en' => 'International Logistics Co.',
            'title_ar' => 'شركة لوجستيات دولية',
            'type' => 'audit',
            'description_en' => 'Transfer Pricing reporting ...',
            'description_ar' => 'تقارير التسعير التحويلي ...',
            'results_en' => 'Global Compliance',
            'results_ar' => 'امتثال عالمي',
            'order' => 3,
            'is_published' => true,
        ]);

        // 2. M&A
        Achievement::create([
            'title_en' => 'Food Sector Acquisition',
            'title_ar' => 'استحواذ في قطاع الأغذية',
            'type' => 'mergers',
            'description_en' => 'Complete Due Diligence for a 50M transaction.',
            'description_ar' => 'فحص نافي للجهالة لصفقة بقيمة 50 مليون.',
            'order' => 4,
            'is_published' => true,
        ]);

        // 3. Feasibility
        Achievement::create([
            'title_en' => 'Plastics & Polymer Plant',
            'title_ar' => 'مصنع بلاستيك وبوليمر',
            'type' => 'feasibility',
            'description_en' => 'Comprehensive feasibility study securing 70% bank financing.',
            'description_ar' => 'دراسة جدوى شاملة أمنت 70% تمويل بنكي.',
            'order' => 5,
            'is_published' => true,
        ]);

        // 4. Tax
        Achievement::create([
            'title_en' => 'General Tax Dispute',
            'title_ar' => 'نظام عام Disputes', // Needs better Arabic key usage in real app
            'type' => 'tax',
            'description_en' => 'Tax General Desc',
            'results_en' => '400K',
            'results_ar' => '400 ألف',
            'order' => 6,
            'is_published' => true,
        ]);
        Achievement::create([
            'title_en' => 'VAT Dispute',
            'title_ar' => 'نزاع ضريبة القيمة المضافة',
            'type' => 'tax',
            'description_en' => 'VAT Desc',
            'results_en' => 'Zero',
            'results_ar' => 'صفر',
            'order' => 7,
            'is_published' => true,
        ]);
        Achievement::create([
            'title_en' => 'Payroll Tax',
            'title_ar' => 'ضريبة كسب العمل',
            'type' => 'tax',
            'description_en' => 'Payroll Desc',
            'results_en' => '300K',
            'results_ar' => '300 ألف',
            'order' => 8,
            'is_published' => true,
        ]);

        // 5. Legal
        $legal = [
            ['key' => 'franchise_contracts', 'desc' => 'franchise_desc'],
            ['key' => 'jsc_incorporation', 'desc' => 'jsc_desc'],
            ['key' => 'commercial_arbitration', 'desc' => 'arbitration_desc'],
            ['key' => 'fidic_contracts', 'desc' => 'fidic_desc'],
        ];

        foreach ($legal as $item) {
            Achievement::create([
                'title_en' => __('achievements.' . $item['key'], [], 'en'),
                'title_ar' => __('achievements.' . $item['key'], [], 'ar'),
                'type' => 'legal',
                'description_en' => __('achievements.' . $item['desc'], [], 'en'),
                'description_ar' => __('achievements.' . $item['desc'], [], 'ar'),
                'order' => 9,
                'is_published' => true,
            ]);
        }
    }
}
