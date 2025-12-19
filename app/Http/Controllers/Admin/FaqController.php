<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Get FAQ categories
     */
    public static function getCategories(): array
    {
        return [
            'audit' => [
                'ar' => 'التدقيق',
                'en' => 'Audit',
                'icon' => 'search'
            ],
            'tax' => [
                'ar' => 'الضرائب',
                'en' => 'Tax',
                'icon' => 'receipt'
            ],
            'corporate' => [
                'ar' => 'تأسيس الشركات',
                'en' => 'Corporate Formation',
                'icon' => 'building'
            ],
            'financial' => [
                'ar' => 'الاستشارات المالية',
                'en' => 'Financial Consulting',
                'icon' => 'trending-up'
            ],
            'arbitration' => [
                'ar' => 'التحكيم',
                'en' => 'Arbitration',
                'icon' => 'gavel'
            ],
            'governance' => [
                'ar' => 'الحوكمة',
                'en' => 'Governance',
                'icon' => 'scale'
            ],
            'laws' => [
                'ar' => 'القوانين',
                'en' => 'Laws',
                'icon' => 'book-open'
            ],
            'iso' => [
                'ar' => 'ISO',
                'en' => 'ISO',
                'icon' => 'award'
            ],
            'new_clients' => [
                'ar' => 'العملاء الجدد',
                'en' => 'New Clients',
                'icon' => 'user-plus'
            ],
            'operations' => [
                'ar' => 'التشغيل والامتثال',
                'en' => 'Operations & Compliance',
                'icon' => 'settings'
            ],
        ];
    }

    public function index(Request $request)
    {
        $query = Faq::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question_ar', 'like', "%{$search}%")
                    ->orWhere('question_en', 'like', "%{$search}%")
                    ->orWhere('answer_ar', 'like', "%{$search}%")
                    ->orWhere('answer_en', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $faqs = $query->orderBy('category_id')->orderBy('order')->paginate(10);
        $categories = self::getCategories();

        return view('admin.faqs.index', compact('faqs', 'categories'));
    }

    public function create()
    {
        $categories = self::getCategories();
        return view('admin.faqs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_ar' => 'required|string|max:500',
            'question_en' => 'required|string|max:500',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
            'category_id' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? Faq::max('order') + 1;

        Faq::create($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', __('admin.faq_created'));
    }

    public function edit(Faq $faq)
    {
        $categories = self::getCategories();
        return view('admin.faqs.edit', compact('faq', 'categories'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question_ar' => 'required|string|max:500',
            'question_en' => 'required|string|max:500',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
            'category_id' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $faq->update($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', __('admin.faq_updated'));
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')
            ->with('success', __('admin.faq_deleted'));
    }

    public function toggleActive(Faq $faq)
    {
        $faq->update(['is_active' => !$faq->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $faq->is_active,
            'message' => $faq->is_active ? __('admin.faq_activated') : __('admin.faq_deactivated')
        ]);
    }
}
