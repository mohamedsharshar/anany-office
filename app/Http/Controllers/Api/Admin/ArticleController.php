<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('author')->latest();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_ar' => 'nullable|string',
            'content_en' => 'nullable|string',
            'excerpt_ar' => 'nullable|string',
            'excerpt_en' => 'nullable|string',
            'featured_image' => 'nullable|image|max:2048',
            'type' => 'required|string', // article, tax_update, etc.
            'category_id' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }

        $validated['slug'] = Str::slug($request->title_en ?? $request->title_ar) . '-' . uniqid();
        $validated['author_id'] = auth()->id();

        $article = Article::create($validated);

        return response()->json($article, 201);
    }

    public function show(Article $article)
    {
        return $article;
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title_ar' => 'filled|string|max:255',
            'type' => 'filled|string',
            'is_published' => 'boolean',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }

        if ($request->filled('title_en')) {
            $validated['slug'] = Str::slug($request->title_en) . '-' . $article->id;
        }

        $article->update($validated);

        return response()->json($article);
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return response()->json(null, 204);
    }
}
