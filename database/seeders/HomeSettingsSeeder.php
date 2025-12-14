<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class HomeSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Office Basic Info
            [
                'key' => 'office_name',
                'value' => 'مكتب عناني للتدقيق والمراجعة',
                'type' => 'string'
            ],
            [
                'key' => 'office_tagline',
                'value' => 'مؤسسة مهنية متكاملة تقدم خدمات التدقيق والضرائب والاستشارات المالية',
                'type' => 'string'
            ],
            [
                'key' => 'office_intro',
                'value' => 'مكتب عناني للتدقيق والمراجعة - مؤسسة مهنية متكاملة تقدم خدمات التدقيق، الضرائب، الاستشارات المالية، الامتثال، الحوكمة، التحكيم، ونظم الجودة، وفقًا للمعايير الدولية للمراجعة (ISA)، والمعايير المصرية، والمتطلبات الصادرة عن الجهات التنظيمية والرقابية.',
                'type' => 'text'
            ],
            [
                'key' => 'office_vision',
                'value' => 'تحقيق مكانة رائدة في مجال التدقيق والامتثال المهني وتقديم خدمات متكاملة تدعم النمو المؤسسي المستدام، وتُعزّز جودة التقارير المالية وتراعي أفضل الممارسات الدولية.',
                'type' => 'text'
            ],
            [
                'key' => 'office_mission',
                'value' => 'تقديم خدمات تدقيق واستشارات مبنية على معايير مهنية صارمة، وتحليل مالي عميق، وضوابط رقابية فعّالة، بما يضمن للعميل معلومات مالية دقيقة تساعده على اتخاذ قرارات سليمة.',
                'type' => 'text'
            ],
            [
                'key' => 'office_values',
                'value' => json_encode([
                    'النزاهة - تطبيق أعلى درجات الصدق والشفافية في جميع مراحل العمل',
                    'الموضوعية - اتخاذ القرارات المهنية وفق الأدلة دون تأثير المصالح الشخصية',
                    'الاستقلالية - الفصل التام بين دور المراجع وأي أثر خارجي',
                    'السرية المهنية - حماية بيانات العملاء باعتبارها أصلًا استراتيجيًا',
                    'الدقة والجودة - استخدام منهجيات دقيقة وفحص شامل',
                    'التطوير المستمر - تحديث أدوات وأساليب التدقيق'
                ]),
                'type' => 'json'
            ],

            // Hero Section
            [
                'key' => 'hero_title',
                'value' => 'مكتب عناني للتدقيق والمراجعة',
                'type' => 'string'
            ],
            [
                'key' => 'hero_subtitle',
                'value' => 'شريكك المهني في التدقيق والامتثال والنمو المستدام',
                'type' => 'string'
            ],
            [
                'key' => 'hero_description',
                'value' => 'نقدم خدمات التدقيق والمراجعة والضرائب والاستشارات المالية وفق أعلى المعايير الدولية، لدعم قراراتكم بمعلومات مالية دقيقة وموثوقة',
                'type' => 'text'
            ],
            [
                'key' => 'hero_cta_text',
                'value' => 'تواصل معنا',
                'type' => 'string'
            ],
            [
                'key' => 'hero_cta_link',
                'value' => '/contact',
                'type' => 'string'
            ],
            [
                'key' => 'hero_video_url',
                'value' => '',
                'type' => 'string'
            ],

            // Statistics
            [
                'key' => 'stat_years_experience',
                'value' => '15',
                'type' => 'string'
            ],
            [
                'key' => 'stat_clients_served',
                'value' => '500',
                'type' => 'string'
            ],
            [
                'key' => 'stat_projects_completed',
                'value' => '1200',
                'type' => 'string'
            ],
            [
                'key' => 'stat_team_members',
                'value' => '50',
                'type' => 'string'
            ],
            [
                'key' => 'stat_success_rate',
                'value' => '98.5',
                'type' => 'string'
            ],

            // Why Choose Us
            [
                'key' => 'why_choose_title',
                'value' => 'لماذا يختار العملاء مكتب عناني؟',
                'type' => 'string'
            ],
            [
                'key' => 'why_choose_description',
                'value' => 'نتميز بالتزامنا الصارم بالمعايير المهنية وخبراتنا الواسعة في مختلف القطاعات',
                'type' => 'text'
            ],
            [
                'key' => 'why_choose_points',
                'value' => json_encode([
                    [
                        'title' => 'التزام صارم بالمعايير الدولية',
                        'description' => 'نطبق المعايير الدولية للمراجعة (ISA) والمعايير المصرية بدقة كاملة',
                        'icon' => 'shield-check'
                    ],
                    [
                        'title' => 'تقارير معتمدة لدى الجهات الرسمية',
                        'description' => 'تقاريرنا معتمدة لدى البنوك والجهات الحكومية والمستثمرين',
                        'icon' => 'certificate'
                    ],
                    [
                        'title' => 'خبرات متخصصة',
                        'description' => 'فريق محترف بخبرة واسعة في التدقيق والضرائب والاستشارات المالية',
                        'icon' => 'users'
                    ],
                    [
                        'title' => 'نظام جودة داخلي',
                        'description' => 'نظام رقابة جودة صارم يضمن دقة جميع أعمالنا',
                        'icon' => 'award'
                    ],
                    [
                        'title' => 'إدارة مخاطر دقيقة',
                        'description' => 'منهجية متقدمة في تحديد وإدارة المخاطر المالية والتشغيلية',
                        'icon' => 'trending-up'
                    ],
                    [
                        'title' => 'دعم شامل للشركات',
                        'description' => 'نرافق عملاءنا من مرحلة التأسيس حتى النمو والتوسع',
                        'icon' => 'briefcase'
                    ]
                ]),
                'type' => 'json'
            ],

            // Contact CTA
            [
                'key' => 'contact_cta_title',
                'value' => 'هل أنت مستعد للبدء؟',
                'type' => 'string'
            ],
            [
                'key' => 'contact_cta_description',
                'value' => 'تواصل معنا اليوم للحصول على استشارة مهنية مجانية حول احتياجات مؤسستك',
                'type' => 'text'
            ],
            [
                'key' => 'contact_phone',
                'value' => '+20 123 456 7890',
                'type' => 'string'
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@anany-office.com',
                'type' => 'string'
            ],
            [
                'key' => 'contact_whatsapp',
                'value' => '+20 123 456 7890',
                'type' => 'string'
            ],
            [
                'key' => 'contact_address',
                'value' => 'القاهرة، مصر',
                'type' => 'string'
            ],

            // Social Media
            [
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/ananyoffice',
                'type' => 'string'
            ],
            [
                'key' => 'social_twitter',
                'value' => 'https://twitter.com/ananyoffice',
                'type' => 'string'
            ],
            [
                'key' => 'social_linkedin',
                'value' => 'https://linkedin.com/company/ananyoffice',
                'type' => 'string'
            ],
            [
                'key' => 'social_instagram',
                'value' => 'https://instagram.com/ananyoffice',
                'type' => 'string'
            ],

            // SEO Settings
            [
                'key' => 'seo_home_title',
                'value' => 'مكتب عناني للتدقيق والمراجعة | خدمات تدقيق واستشارات مالية محترفة',
                'type' => 'string'
            ],
            [
                'key' => 'seo_home_description',
                'value' => 'مكتب عناني للتدقيق والمراجعة - نقدم خدمات التدقيق والضرائب والاستشارات المالية والحوكمة وفق المعايير الدولية',
                'type' => 'text'
            ],
            [
                'key' => 'seo_home_keywords',
                'value' => 'تدقيق، مراجعة، ضرائب، استشارات مالية، حوكمة، ISO، محاسبة',
                'type' => 'string'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type']
                ]
            );
        }
    }
}
