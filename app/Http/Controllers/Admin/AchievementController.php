<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Industry;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $query = Achievement::with(['industry', 'service']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        if ($request->filled('industry')) {
            $query->where('client_industry_id', $request->industry);
        }

        $achievements = $query->orderBy('order')->paginate(10);
        $industries = Industry::active()->ordered()->get();

        return view('admin.achievements.index', compact('achievements', 'industries'));
    }

    public function create()
    {
        $industries = Industry::active()->ordered()->get();
        $services = Service::active()->ordered()->get();
        return view('admin.achievements.create', compact('industries', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'client_name' => 'nullable|string|max:255',
            'client_industry_id' => 'nullable|exists:industries,id',
            'service_id' => 'nullable|exists:services,id',
            'results_ar' => 'nullable|string',
            'results_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'order' => 'nullable|integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_published'] = $request->has('is_published');
        $validated['order'] = $validated['order'] ?? Achievement::max('order') + 1;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }

        if ($validated['is_published']) {
            $validated['published_at'] = now();
        }

        Achievement::create($validated);

        return redirect()->route('admin.achievements.index')
            ->with('success', __('admin.achievement_created'));
    }

    public function edit(Achievement $achievement)
    {
        $industries = Industry::active()->ordered()->get();
        $services = Service::active()->ordered()->get();
        return view('admin.achievements.edit', compact('achievement', 'industries', 'services'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'client_name' => 'nullable|string|max:255',
            'client_industry_id' => 'nullable|exists:industries,id',
            'service_id' => 'nullable|exists:services,id',
            'results_ar' => 'nullable|string',
            'results_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'order' => 'nullable|integer',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            if ($achievement->image) {
                Storage::disk('public')->delete($achievement->image);
            }
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }

        if ($validated['is_published'] && !$achievement->published_at) {
            $validated['published_at'] = now();
        }

        $achievement->update($validated);

        return redirect()->route('admin.achievements.index')
            ->with('success', __('admin.achievement_updated'));
    }

    public function destroy(Achievement $achievement)
    {
        if ($achievement->image) {
            Storage::disk('public')->delete($achievement->image);
        }

        $achievement->delete();

        return redirect()->route('admin.achievements.index')
            ->with('success', __('admin.achievement_deleted'));
    }

    public function togglePublish(Achievement $achievement)
    {
        $achievement->update([
            'is_published' => !$achievement->is_published,
            'published_at' => !$achievement->is_published ? now() : $achievement->published_at
        ]);

        return response()->json([
            'success' => true,
            'is_published' => $achievement->is_published,
            'message' => $achievement->is_published ? __('admin.achievement_published') : __('admin.achievement_unpublished')
        ]);
    }

    public function toggleFeatured(Achievement $achievement)
    {
        $achievement->update(['is_featured' => !$achievement->is_featured]);

        return response()->json([
            'success' => true,
            'is_featured' => $achievement->is_featured,
            'message' => $achievement->is_featured ? __('admin.achievement_featured') : __('admin.achievement_unfeatured')
        ]);
    }
}
