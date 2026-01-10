<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KnowledgeCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::published()->with('author')->latest('published_at');

        // Filter by type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                  ->orWhere('title_en', 'like', "%{$search}%")
                  ->orWhere('excerpt_ar', 'like', "%{$search}%")
                  ->orWhere('excerpt_en', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate(12)->withQueryString();
        $types = Article::getTypes();
        $featuredArticles = Article::published()->featured()->latest()->take(3)->get();

        // Return partial view for AJAX requests
        if ($request->ajax() || $request->has('ajax')) {
            return view('partials.articles-grid', compact('articles'));
        }

        return view('knowledge-center', compact('articles', 'types', 'featuredArticles'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->published()->firstOrFail();
        
        // Increment views only once per session
        $viewedArticles = session()->get('viewed_articles', []);
        
        if (!in_array($article->id, $viewedArticles)) {
            $article->increment('views_count');
            $viewedArticles[] = $article->id;
            session()->put('viewed_articles', $viewedArticles);
        }

        // Related articles
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('type', $article->type)
            ->latest()
            ->take(3)
            ->get();

        return view('knowledge-center-show', compact('article', 'relatedArticles'));
    }

    public function download($slug)
    {
        $article = Article::where('slug', $slug)->published()->downloadable()->firstOrFail();

        if (!$article->downloadable_file || !Storage::disk('public')->exists($article->downloadable_file)) {
            abort(404, 'الملف غير موجود');
        }

        // Increment download count
        $article->increment('download_count');

        $fileName = $article->file_name ?: basename($article->downloadable_file);
        
        return Storage::disk('public')->download($article->downloadable_file, $fileName);
    }
}
