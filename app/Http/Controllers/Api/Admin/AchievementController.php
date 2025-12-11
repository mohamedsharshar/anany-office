<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        return Achievement::with(['industry', 'service'])->orderBy('order')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'type' => 'nullable|string',
            'client_name' => 'nullable|string',
            'client_industry_id' => 'nullable|exists:industries,id',
            'service_id' => 'nullable|exists:services,id',
            'image' => 'nullable|image|max:2048',
            'featured_image' => 'nullable|image|max:2048',
            'results_ar' => 'nullable|string',
            'results_en' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('achievements', 'public');
        }

        $achievement = Achievement::create($validated);

        return response()->json($achievement, 201);
    }

    public function show(Achievement $achievement)
    {
        return $achievement->load(['industry', 'service']);
    }

    public function update(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'title_ar' => 'filled|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'type' => 'nullable|string',
            'client_name' => 'nullable|string',
            'client_industry_id' => 'nullable|exists:industries,id',
            'service_id' => 'nullable|exists:services,id',
            'image' => 'nullable|image|max:2048',
            'featured_image' => 'nullable|image|max:2048',
            'results_ar' => 'nullable|string',
            'results_en' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('achievements', 'public');
        }

        $achievement->update($validated);

        return response()->json($achievement);
    }

    public function destroy(Achievement $achievement)
    {
        $achievement->delete();
        return response()->json(null, 204);
    }
}
