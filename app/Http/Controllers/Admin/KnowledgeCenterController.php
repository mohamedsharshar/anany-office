<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KnowledgeCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('author')->latest();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(15)->withQueryString();
        $types = Article::getTypes();

        return view('admin.knowledge-center.index', compact('articles', 'types'));
    }

    public function create()
    {
        $types = Article::getTypes();
        return view('admin.knowledge-center.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_ar' => 'nullable|string',
            'content_en' => 'nullable|string',
            'excerpt_ar' => 'nullable|string|max:500',
            'excerpt_en' => 'nullable|string|max:500',
            'type' => 'required|string|in:article,tax,financial,economic,awareness,guide',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'downloadable_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:10240',
            'is_featured' => 'boolean',
            'is_downloadable' => 'boolean',
            'is_published' => 'boolean',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('articles/images', 'public');
        }

        // Handle downloadable file upload
        if ($request->hasFile('downloadable_file')) {
            $file = $request->file('downloadable_file');
            $validated['downloadable_file'] = $file->store('articles/files', 'public');
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['is_downloadable'] = true;
        }

        // Set author
        $validated['author_id'] = auth()->id();

        // Set published_at if publishing
        if ($request->boolean('is_published')) {
            $validated['published_at'] = now();
        }

        // Generate slug
        $validated['slug'] = Str::slug($validated['title_en'] ?: $validated['title_ar']) . '-' . uniqid();

        Article::create($validated);

        return redirect()->route('admin.knowledge-center.index')
            ->with('success', 'تم إضافة المحتوى بنجاح');
    }

    public function edit(Article $article)
    {
        $types = Article::getTypes();
        return view('admin.knowledge-center.edit', compact('article', 'types'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_ar' => 'nullable|string',
            'content_en' => 'nullable|string',
            'excerpt_ar' => 'nullable|string|max:500',
            'excerpt_en' => 'nullable|string|max:500',
            'type' => 'required|string|in:article,tax,financial,economic,awareness,guide',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'downloadable_file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:10240',
            'is_featured' => 'boolean',
            'is_downloadable' => 'boolean',
            'is_published' => 'boolean',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('articles/images', 'public');
        }

        // Handle downloadable file upload
        if ($request->hasFile('downloadable_file')) {
            // Delete old file
            if ($article->downloadable_file) {
                Storage::disk('public')->delete($article->downloadable_file);
            }
            $file = $request->file('downloadable_file');
            $validated['downloadable_file'] = $file->store('articles/files', 'public');
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['is_downloadable'] = true;
        }

        // Set published_at if publishing for first time
        if ($request->boolean('is_published') && !$article->is_published) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        return redirect()->route('admin.knowledge-center.index')
            ->with('success', 'تم تحديث المحتوى بنجاح');
    }

    public function destroy(Article $article)
    {
        // Delete files
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }
        if ($article->downloadable_file) {
            Storage::disk('public')->delete($article->downloadable_file);
        }

        $article->delete();

        return redirect()->route('admin.knowledge-center.index')
            ->with('success', 'تم حذف المحتوى بنجاح');
    }

    public function togglePublish(Article $article)
    {
        $article->update([
            'is_published' => !$article->is_published,
            'published_at' => !$article->is_published ? now() : $article->published_at,
        ]);

        return response()->json([
            'success' => true,
            'is_published' => $article->is_published,
            'message' => $article->is_published ? 'تم النشر بنجاح' : 'تم إلغاء النشر'
        ]);
    }

    public function toggleFeatured(Article $article)
    {
        $article->update(['is_featured' => !$article->is_featured]);

        return response()->json([
            'success' => true,
            'is_featured' => $article->is_featured,
            'message' => $article->is_featured ? 'تم التمييز بنجاح' : 'تم إلغاء التمييز'
        ]);
    }

    public function deleteFile(Article $article)
    {
        if ($article->downloadable_file) {
            Storage::disk('public')->delete($article->downloadable_file);
            $article->update([
                'downloadable_file' => null,
                'file_name' => null,
                'is_downloadable' => false,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'تم حذف الملف بنجاح']);
    }
}
