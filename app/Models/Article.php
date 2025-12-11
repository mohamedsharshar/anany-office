<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title_ar',
        'title_en',
        'slug',
        'content_ar',
        'content_en',
        'excerpt_ar',
        'excerpt_en',
        'featured_image',
        'type',
        'category_id',
        'author_id',
        'views_count',
        'is_featured',
        'is_published',
        'published_at',
        'meta_keywords',
        'meta_description'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
