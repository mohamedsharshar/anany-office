<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Industry;

class IndustrySeeder extends Seeder
{
    public function run()
    {
        $industries = [
            [
                'name_en' => 'Industrial Sector',
                'name_ar' => 'القطاع الصناعي',
                'slug' => 'industrial',
                'icon' => 'factory',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Comprehensive audit and tax services for manufacturing plants, ensuring compliance with industrial regulations and cost optimization.',
                'description_ar' => 'خدمات تدقيق وضرائب شاملة للمصانع والمنشآت الصناعية، مع ضمان الامتثال للوائح الصناعية وتحسين التكاليف التشغيلية.'
            ],
            [
                'name_en' => 'Commercial Sector',
                'name_ar' => 'القطاع التجاري',
                'slug' => 'commercial',
                'icon' => 'shopping-bag',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Tailored financial solutions for retail and wholesale businesses, focusing on inventory management, VAT compliance, and profitability analysis.',
                'description_ar' => 'حلول مالية مخصصة لشركات التجزئة والجملة، مع التركيز على إدارة المخزون، الامتثال لضريبة القيمة المضافة، وتحليل الربحية.'
            ],
            [
                'name_en' => 'Construction & Real Estate',
                'name_ar' => 'قطاع المقاولات والعقارات',
                'slug' => 'construction',
                'icon' => 'hard-hat',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Specialized accounting for contractors and developers, handling project-based accounting, percentage of completion revenue recognition, and tax planning.',
                'description_ar' => 'محاسبة متخصصة للمقاولين والمطورين، تشمل المحاسبة المبنية على المشاريع، الاعتراف بالإيراد وفق نسبة الإنجاز، والتخطيط الضريبي.'
            ],
            [
                'name_en' => 'Technology & IT',
                'name_ar' => 'قطاع التكنولوجيا',
                'slug' => 'technology',
                'icon' => 'cpu',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Advisory services for tech companies, software houses, and fintechs, covering IP valuation, R&D tax incentives, and global expansion strategies.',
                'description_ar' => 'خدمات استشارية لشركات التكنولوجيا والبرمجيات، تغطي تقييم الملكية الفكرية، الحوافز الضريبية للبحث والتطوير، واستراتيجيات التوسع العالمي.'
            ],
            [
                'name_en' => 'Healthcare',
                'name_ar' => 'القطاع الطبي والرعاية الصحية',
                'slug' => 'healthcare',
                'icon' => 'heart-pulse',
                'image' => 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Audit and consulting for hospitals, clinics, and pharmaceutical companies, ensuring regulatory compliance and operational efficiency.',
                'description_ar' => 'تدقيق واستشارات للمستشفيات والعيادات وشركات الأدوية، لضمان الامتثال التنظيمي وتحسين الكفاءة التشغيلية.'
            ],
            [
                'name_en' => 'Education',
                'name_ar' => 'قطاع التعليم',
                'slug' => 'education',
                'icon' => 'graduation-cap',
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Financial management for schools and universities, optimizing tuition revenue structures, budgeting, and cost control.',
                'description_ar' => 'الإدارة المالية للمدارس والجامعات، تحسين هياكل إيرادات المصروفات الدراسية، إعداد الموازنات، ومراقبة التكاليف.'
            ],
            [
                'name_en' => 'Logistics & Transport',
                'name_ar' => 'اللوجستيات والنقل',
                'slug' => 'logistics',
                'icon' => 'truck',
                'image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Support for shipping and logistics firms, addressing fleet management costs, customs regulations, and international tax treaties.',
                'description_ar' => 'دعم لشركات الشحن والخدمات اللوجستية، معالجة تكاليف إدارة الأسطول، واللوائح الجمركية، والمعاهدات الضريبية الدولية.'
            ],
            [
                'name_en' => 'Service Sector',
                'name_ar' => 'القطاع الخدمي',
                'slug' => 'services',
                'icon' => 'briefcase',
                'image' => 'https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'description_en' => 'Professional services for consulting firms, agencies, and other service providers, focusing on resource allocation and profitability.',
                'description_ar' => 'خدمات مهنية لشركات الاستشارات والوكالات ومقدمي الخدمات، مع التركيز على تخصيص الموارد وتحليل الربحية.'
            ],
            [
                'name_en' => 'SMEs',
                'name_ar' => 'الشركات الصغيرة والمتوسطة',
                'slug' => 'smes',
                'icon' => 'store',
                'image' => 'https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Growth-oriented financial services including bookkeeping, tax compliance, and scalability planning for establishing businesses.',
                'description_ar' => 'خدمات مالية موجهة للنمو تشمل مسك الدفاتر، الامتثال الضريبي، وتخطيط القابلية للتوسع للشركات الصاعدة.'
            ],
            [
                'name_en' => 'Startups',
                'name_ar' => 'الشركات الناشئة',
                'slug' => 'startups',
                'icon' => 'rocket',
                'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'description_en' => 'Strategic advisory for startups from seed to exit, including valuation, fundraising support, and setting up robust financial foundations.',
                'description_ar' => 'استشارات استراتيجية للشركات الناشئة من التأسيس حتى التخارج، تشمل التقييم المالي، دعم جولات التمويل، وبناء أسس مالية متينة.'
            ],
        ];

        foreach ($industries as $index => $ind) {
            Industry::updateOrCreate(
                ['slug' => $ind['slug']],
                array_merge($ind, ['order' => $index + 1, 'is_active' => true])
            );
        }
    }
}
