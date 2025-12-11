<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvestmentOpportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvestmentOpportunityController extends Controller
{
    public function index()
    {
        return InvestmentOpportunity::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'full_analysis_ar' => 'nullable|string',
            'full_analysis_en' => 'nullable|string',
            'sector_ar' => 'nullable|string',
            'sector_en' => 'nullable|string',
            'investment_type' => 'nullable|string',
            'initial_investment' => 'nullable|numeric',
            'expected_roi_percentage' => 'nullable|numeric',
            'roi_period_years' => 'nullable|numeric',
            'risk_level' => 'nullable|string',
            'featured_image' => 'nullable|image|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|max:10240', // 10MB
            'financial_summary' => 'nullable|array', // JSON input
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('investments/covers', 'public');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('investments/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        $validated['slug'] = Str::slug($request->title_en ?? $request->title_ar) . '-' . uniqid();
        $validated['published_at'] = now();

        $opportunity = InvestmentOpportunity::create($validated);

        return response()->json($opportunity, 201);
    }

    public function show(InvestmentOpportunity $investment_opportunity)
    {
        return $investment_opportunity;
    }

    public function update(Request $request, InvestmentOpportunity $investment_opportunity)
    {
        $validated = $request->validate([
            'title_ar' => 'filled|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'full_analysis_ar' => 'nullable|string',
            'sector_ar' => 'nullable|string',
            'initial_investment' => 'nullable|numeric',
            'featured_image' => 'nullable|image|max:2048',
            'gallery' => 'nullable|array',
            'financial_summary' => 'nullable|array',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('investments/covers', 'public');
        }

        // Logic to append or replace gallery? For API simplicity, let's assume replacement if sent, 
        // or we need a specific 'add_to_gallery' endpoint. 
        // For now, simpler to Replace if provided.
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('investments/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        if ($request->filled('title_en')) {
            $validated['slug'] = Str::slug($request->title_en) . '-' . $investment_opportunity->id;
        }

        $investment_opportunity->update($validated);

        return response()->json($investment_opportunity);
    }

    public function destroy(InvestmentOpportunity $investment_opportunity)
    {
        $investment_opportunity->delete();
        return response()->json(null, 204);
    }
}
