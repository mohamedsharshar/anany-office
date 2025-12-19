<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;
    protected $fillable = [
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'type',
        'client_name',
        'client_industry_id',
        'service_id',
        'image',
        'featured_image',
        'results_ar',
        'results_en',
        'order',
        'is_featured',
        'is_published',
        'published_at'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Accessors
    public function getTitleAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->title_ar : ($this->title_en ?: $this->title_ar);
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->description_ar : ($this->description_en ?: $this->description_ar);
    }

    public function getResultsAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->results_ar : ($this->results_en ?: $this->results_ar);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function industry()
    {
        return $this->belongsTo(Industry::class, 'client_industry_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
