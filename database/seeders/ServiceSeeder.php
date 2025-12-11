<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'name_en' => 'Audit & Assurance',
                'name_ar' => 'المراجعة والتدقيق',
                'icon' => 'calculator',
                'description_en' => 'Comprehensive audit services ensuring compliance and accuracy.',
                'description_ar' => 'خدمات تدقيق شاملة تضمن الامتثال والدقة.',
            ],
            [
                'name_en' => 'Tax Services',
                'name_ar' => 'الخدمات الضريبية',
                'icon' => 'scale',
                'description_en' => 'Expert tax planning and dispute resolution.',
                'description_ar' => 'تخطيط ضريبي خبير وحل النزاعات.',
            ],
            [
                'name_en' => 'Corporate Services',
                'name_ar' => 'خدمات الشركات',
                'icon' => 'building-2',
                'description_en' => 'Company formation and structural consulting.',
                'description_ar' => 'تأسيس الشركات والاستشارات الهيكلية.',
            ],
            [
                'name_en' => 'Financial Advisory',
                'name_ar' => 'الاستشارات المالية',
                'icon' => 'trending-up',
                'description_en' => 'Strategic financial advice for growth.',
                'description_ar' => 'مشورة مالية استراتيجية للنمو.',
            ],
            [
                'name_en' => 'Business Consulting',
                'name_ar' => 'استشارات الأعمال',
                'icon' => 'briefcase',
                'description_en' => 'Optimizing business processes and efficiency.',
                'description_ar' => 'تحسين عميات الأعمال والكفاءة.',
            ],
            [
                'name_en' => 'Risk Management',
                'name_ar' => 'إدارة المخاطر',
                'icon' => 'shield-check',
                'description_en' => 'Identifying and mitigating business risks.',
                'description_ar' => 'تحديد وتخفيف مخاطر الأعمال.',
            ],
        ];

        foreach ($services as $index => $s) {
            Service::create(array_merge($s, [
                'slug' => Str::slug($s['name_en']),
                'is_active' => true,
                'order' => $index + 1
            ]));
        }
    }
}
