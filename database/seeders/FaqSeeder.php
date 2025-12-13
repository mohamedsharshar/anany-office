<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            // 1. Audit
            [
                'category_id' => 'audit',
                'question_ar' => 'ما هي منهجية التدقيق المعتمدة لدى مكتب عناني؟',
                'question_en' => 'What is the implementation methodology adopted by Anany Office?',
                'answer_ar' => "يعتمد المكتب على منهجية مراجعة شاملة وفق مراحل مهنية واضحة:\n1. فهم نشاط العميل وتحليل بيئته المالية.\n2. تقييم المخاطر الجوهرية.\n3. اختبار الضوابط الداخلية.\n4. إجراءات المراجعة التفصيلية والتحليلية.\n5. إصدار التقرير المهني المستقل.",
                'answer_en' => "The office relies on a comprehensive audit methodology according to clear professional stages:\n1. Understanding the client's business and financial environment.\n2. Assessing material risks.\n3. Testing internal controls.\n4. Detailed and analytical audit procedures.\n5. Issuing the independent professional report.",
            ],
            [
                'category_id' => 'audit',
                'question_ar' => 'ما هي أنواع خدمات المراجعة التي تقدمونها؟',
                'question_en' => 'What types of audit services do you provide?',
                'answer_ar' => 'نقدم خدمات متنوعة تشمل: المراجعة القانونية السنوية، المراجعة الدورية (ربع سنوية / نصف سنوية)، المراجعة الداخلية، المراجعة الاستقصائية، فحص الضوابط الداخلية، وتقارير الاعتماد للبنوك والمستثمرين.',
                'answer_en' => 'We provide various services including: Annual statutory audit, periodic audit (quarterly/semi-annual), internal audit, investigative audit, internal control examination, and accreditation reports for banks and investors.',
            ],
            [
                'category_id' => 'audit',
                'question_ar' => 'هل تقدمون خدمات المراجعة الداخلية؟',
                'question_en' => 'Do you provide internal audit services?',
                'answer_ar' => 'نعم، نقدم خدمات المراجعة الداخلية التي تشمل تقييم شامل للضوابط الداخلية، السياسات، وإدارة المخاطر لتحسين الكفاءة التشغيلية.',
                'answer_en' => 'Yes, we provide internal audit services which include a comprehensive assessment of internal controls, policies, and risk management to improve operational efficiency.',
            ],

            // 2. Tax
            [
                'category_id' => 'tax',
                'question_ar' => 'ما هي الخدمات الضريبية التي يغطيها المكتب؟',
                'question_en' => 'What tax services does the office cover?',
                'answer_ar' => 'نغطي جميع الجوانب الضريبية بما في ذلك: الإقرارات الضريبية (دخل، قيمة مضافة)، الفحص الضريبي، لجان الطعن، الفاتورة والإيصال الإلكتروني، التخطيط الضريبي، والتسويات الضريبية.',
                'answer_en' => 'We cover all tax aspects including: Tax returns (income, VAT), tax examination, appeal committees, e-invoicing and e-receipt, tax planning, and tax settlements.',
            ],
            [
                'category_id' => 'tax',
                'question_ar' => 'كيف تساعدون في حالات الفحص الضريبي؟',
                'question_en' => 'How do you help in tax examination cases?',
                'answer_ar' => 'نقوم بإعداد ملف الفحص الضريبي وتجهيز كافة المستندات، وتمثيل العميل أمام مأموريات الضرائب، والرد على الملاحظات الفنية، والوصول إلى أفضل التسويات القانونية.',
                'answer_en' => 'We prepare the tax examination file and all documents, represent the client before tax authorities, respond to technical observations, and reach the best legal settlements.',
            ],
            [
                'category_id' => 'tax',
                'question_ar' => 'هل تدعمون منظومة الفاتورة الإلكترونية؟',
                'question_en' => 'Do you support the e-invoicing system?',
                'answer_ar' => 'نعم، نساعد الشركات في التسجيل في منظومة الفاتورة والإيصال الإلكتروني، والتكامل مع الأنظمة المحاسبية، وتدريب الموظفين على استخدام المنظومة.',
                'answer_en' => 'Yes, we help companies register in the e-invoicing and e-receipt system, integrate with accounting systems, and train employees on using the system.',
            ],

            // 3. Corporate Formation
            [
                'category_id' => 'corporate',
                'question_ar' => 'ما هي أنواع الشركات التي يمكنكم تأسيسها؟',
                'question_en' => 'What types of companies can you establish?',
                'answer_ar' => 'نساعد في تأسيس كافة أنواع الشركات: شركات ذات مسؤولية محدودة، شركات مساهمة، شركات الشخص الواحد، شركات التوصية البسيطة، بالإضافة إلى فروع الشركات الأجنبية ومكاتب التمثيل.',
                'answer_en' => 'We help establish all types of companies: Limited Liability Companies (LLC), Joint Stock Companies, One Person Companies, Limited Partnership Companies, as well as foreign company branches and representative offices.',
            ],
            [
                'category_id' => 'corporate',
                'question_ar' => 'كم يستغرق وقت تأسيس الشركة؟',
                'question_en' => 'How long does company formation take?',
                'answer_ar' => 'تختلف المدة حسب نوع الشركة، ولكننا نتميز بإجراءات تأسيس سريعة ومنظمة بفضل خبرتنا الواسعة في التعامل مع الهيئة العامة للاستثمار والجهات المعنية.',
                'answer_en' => 'The duration varies by company type, but we distinguish ourselves with fast and organized formation procedures thanks to our extensive experience dealing with GAFI and relevant authorities.',
            ],

            // 4. Financial Consulting
            [
                'category_id' => 'financial',
                'question_ar' => 'ما هي خدمات الاستشارات المالية المتاحة؟',
                'question_en' => 'What financial consulting services are available?',
                'answer_ar' => 'تشمل خدماتنا: دراسات الجدوى الاقتصادية، التقييم المالي للشركات، إعداد الموازنات التقديرية، التحليل المالي، إدارة المخاطر المالية، وإعادة هيكلة التمويل.',
                'answer_en' => 'Our services include: Economic feasibility studies, corporate financial valuation, budget preparation, financial analysis, financial risk management, and debt restructuring.',
            ],
            [
                'category_id' => 'financial',
                'question_ar' => 'هل تقومون بإعداد دراسات الجدوى؟',
                'question_en' => 'Do you prepare feasibility studies?',
                'answer_ar' => 'نعم، نقوم بإعداد دراسات جدوى شاملة ومعتمدة تغطي الجوانب التسويقية والفنية والمالية لمساعدة المستثمرين على اتخاذ قرارات مدروسة.',
                'answer_en' => 'Yes, we prepare comprehensive and accredited feasibility studies covering marketing, technical, and financial aspects to help investors make informed decisions.',
            ],

            // 5. Arbitration
            [
                'category_id' => 'arbitration',
                'question_ar' => 'ما هو دوركم في التحكيم التجاري؟',
                'question_en' => 'What is your role in commercial arbitration?',
                'answer_ar' => 'نقدم خدمات التحكيم التجاري وتسوية المنازعات المالية، إعداد المذكرات القانونية، وصياغة العقود التجارية لحماية حقوق عملائنا.',
                'answer_en' => 'We provide commercial arbitration and financial dispute resolution services, preparation of legal memos, and drafting of commercial contracts to protect our clients\' rights.',
            ],

            // 6. Governance
            [
                'category_id' => 'governance',
                'question_ar' => 'كيف تطبقون الحوكمة المؤسسية؟',
                'question_en' => 'How do you apply corporate governance?',
                'answer_ar' => 'نساعد الشركات في بناء أطر حوكمة فعالة، تطوير السياسات والإجراءات، فصل المهام، وضمان الامتثال لمتطلبات الجهات الرقابية لتعزيز الشفافية والمساءلة.',
                'answer_en' => 'We help companies build effective governance frameworks, develop policies and procedures, segregate duties, and ensure compliance with regulatory requirements to enhance transparency and accountability.',
            ],

            // 7. Laws
            [
                'category_id' => 'laws',
                'question_ar' => 'هل تقدمون استشارات قانونية للشركات؟',
                'question_en' => 'Do you provide legal consultations for companies?',
                'answer_ar' => 'نعم، نقدم استشارات قانونية فيما يخص تأسيس الشركات، عقود العمل، القوانين التجارية، ومراجعة الالتزامات القانونية للشركة.',
                'answer_en' => 'Yes, we provide legal consultations regarding company formation, labor contracts, commercial laws, and review of the company\'s legal obligations.',
            ],

            // 8. ISO
            [
                'category_id' => 'iso',
                'question_ar' => 'ما هي شهادات الأيزو التي تدعمونها؟',
                'question_en' => 'What ISO certifications do you support?',
                'answer_ar' => 'ندعم التأهيل لمجموعة واسعة من الشهادات منها: ISO 9001 (الجودة)، ISO 14001 (البيئة)، ISO 45001 (السلامة)، ISO 27001 (أمن المعلومات)، وغيرها.',
                'answer_en' => 'We support qualification for a wide range of certifications including: ISO 9001 (Quality), ISO 14001 (Environment), ISO 45001 (Safety), ISO 27001 (Information Security), and others.',
            ],

            // 9. New Clients
            [
                'category_id' => 'new_clients',
                'question_ar' => 'كيف يمكنني البدء في التعامل مع مكتب عناني؟',
                'question_en' => 'How can I start dealing with Anany Office?',
                'answer_ar' => 'يمكنك التواصل معنا عبر صفحة "تواصل معنا" أو الاتصال بالأرقام الموضحة. سيقوم فريقنا بتحديد موعد لمناقشة احتياجاتك وتقديم العرض المالي والفني المناسب.',
                'answer_en' => 'You can contact us via the "Contact Us" page or call the listed numbers. Our team will schedule a meeting to discuss your needs and provide the appropriate financial and technical proposal.',
            ],
            [
                'category_id' => 'new_clients',
                'question_ar' => 'ما هي المستندات المطلوبة للتعاقد؟',
                'question_en' => 'What documents are required for contracting?',
                'answer_ar' => 'تختلف المستندات حسب الخدمة المطلوبة (تدقيق، ضرائب، تأسيس). بشكل عام نحتاج للاطلاع على السجل التجاري، البطاقة الضريبية، والنظام الأساسي للشركة كبداية.',
                'answer_en' => 'Documents vary depending on the service required (audit, tax, formation). Generally, we need to see the commercial register, tax card, and company bylaws to start.',
            ],

            // 10. Operations and Compliance
            [
                'category_id' => 'operations',
                'question_ar' => 'ما المقصود بخدمات التشغيل والامتثال؟',
                'question_en' => 'What is meant by Operations and Compliance services?',
                'answer_ar' => 'نهدف إلى التأكد من أن عمليات الشركة تسير وفق القوانين واللوائح الداخلية، ومراجعة الدورة المستندية، وتحسين الكفاءة التشغيلية لتقليل المخاطر.',
                'answer_en' => 'We aim to ensure that company operations run according to laws and internal regulations, review the documentary cycle, and improve operational efficiency to reduce risks.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::create([
                'category_id' => $faq['category_id'],
                'question_ar' => $faq['question_ar'],
                'question_en' => $faq['question_en'],
                'answer_ar' => $faq['answer_ar'],
                'answer_en' => $faq['answer_en'],
                'order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
