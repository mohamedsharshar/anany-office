<?php

namespace App\Models;

use App\Helpers\MarkdownHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory; // Added
    protected $fillable = [
        'title_ar',
        'title_en',
        'slug',
        'content_ar',
        'content_en',
        'excerpt_ar',
        'excerpt_en',
        'featured_image',
        'downloadable_file',
        'file_name',
        'type',
        'category_id',
        'author_id',
        'views_count',
        'download_count',
        'is_featured',
        'is_downloadable',
        'is_published',
        'published_at',
        'meta_keywords',
        'meta_description'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_downloadable' => 'boolean',
        'is_published' => 'boolean',
    ];

    // Boot method to auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title_en ?: $article->title_ar) . '-' . uniqid();
            }
        });
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDownloadable($query)
    {
        return $query->where('is_downloadable', true);
    }

    // Accessors
    public function getTitleAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->title_ar : ($this->title_en ?: $this->title_ar);
    }

    public function getContentAttribute()
    {
        $content = app()->getLocale() == 'ar' ? $this->content_ar : ($this->content_en ?: $this->content_ar);
        return MarkdownHelper::parse($content);
    }

    // Get raw content without markdown parsing
    public function getRawContentAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->content_ar : ($this->content_en ?: $this->content_ar);
    }

    public function getExcerptAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->excerpt_ar : ($this->excerpt_en ?: $this->excerpt_ar);
    }

    public function getImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
    }

    public function getFileUrlAttribute()
    {
        if ($this->downloadable_file) {
            return asset('storage/' . $this->downloadable_file);
        }
        return null;
    }

    // Type labels
    public static function getTypes()
    {
        return [
            'article' => ['ar' => 'مقال', 'en' => 'Article', 'color' => 'bg-primary-600'],
            'tax' => ['ar' => 'ضرائب', 'en' => 'Tax', 'color' => 'bg-secondary-800'],
            'financial' => ['ar' => 'مالي', 'en' => 'Financial', 'color' => 'bg-green-600'],
            'economic' => ['ar' => 'اقتصادي', 'en' => 'Economic', 'color' => 'bg-blue-800'],
            'awareness' => ['ar' => 'توعوي', 'en' => 'Awareness', 'color' => 'bg-orange-600'],
            'guide' => ['ar' => 'دليل', 'en' => 'Guide', 'color' => 'bg-purple-600'],
        ];
    }

    public function getTypeLabelAttribute()
    {
        $types = self::getTypes();
        $locale = app()->getLocale();
        return $types[$this->type][$locale] ?? $this->type;
    }

    public function getTypeColorAttribute()
    {
        $types = self::getTypes();
        return $types[$this->type]['color'] ?? 'bg-gray-600';
    }
}
