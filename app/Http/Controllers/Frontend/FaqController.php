<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        // Fetch active FAQs ordered by category and order
        $faqs = Faq::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->groupBy('category_id'); // Group by category for the view

        // Define categories based on the user's list
        // Mapping category_id (slug) to Display Name (AR/EN)
        $categories = [
            'audit' => [
                'ar' => 'التدقيق',
                'en' => 'Audit',
                'icon' => 'fas fa-search-dollar'
            ],
            'tax' => [
                'ar' => 'الضرائب',
                'en' => 'Tax',
                'icon' => 'fas fa-file-invoice-dollar'
            ],
            'corporate' => [
                'ar' => 'تأسيس الشركات',
                'en' => 'Corporate Formation',
                'icon' => 'fas fa-building'
            ],
            'financial' => [
                'ar' => 'الاستشارات المالية',
                'en' => 'Financial Consulting',
                'icon' => 'fas fa-chart-line'
            ],
            'arbitration' => [
                'ar' => 'التحكيم',
                'en' => 'Arbitration',
                'icon' => 'fas fa-gavel'
            ],
            'governance' => [
                'ar' => 'الحوكمة',
                'en' => 'Governance',
                'icon' => 'fas fa-balance-scale'
            ],
            'laws' => [
                'ar' => 'القوانين',
                'en' => 'Laws',
                'icon' => 'fas fa-book'
            ],
            'iso' => [
                'ar' => 'ISO',
                'en' => 'ISO',
                'icon' => 'fas fa-certificate'
            ],
            'new_clients' => [
                'ar' => 'العملاء الجدد',
                'en' => 'New Clients',
                'icon' => 'fas fa-user-plus'
            ],
            'operations' => [
                'ar' => 'التشغيل والامتثال',
                'en' => 'Operations and Compliance',
                'icon' => 'fas fa-cogs'
            ],
        ];

        return view('frontend.faq.index', compact('faqs', 'categories'));
    }
}
