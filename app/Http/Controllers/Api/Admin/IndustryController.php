<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IndustryController extends Controller
{
    public function index()
    {
        return Industry::orderBy('order')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'icon' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('industries', 'public');
        }

        $validated['slug'] = Str::slug($request->name_en ?? $request->name_ar) . '-' . uniqid();

        $industry = Industry::create($validated);

        return response()->json($industry, 201);
    }

    public function show(Industry $industry)
    {
        return $industry;
    }

    public function update(Request $request, Industry $industry)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'icon' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('industries', 'public');
        }

        if ($request->filled('name_en')) {
            $validated['slug'] = Str::slug($request->name_en) . '-' . $industry->id;
        }

        $industry->update($validated);

        return response()->json($industry);
    }

    public function destroy(Industry $industry)
    {
        $industry->delete();
        return response()->json(null, 204);
    }
}
