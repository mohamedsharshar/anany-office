<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Service extends Model
{
    use Searchable;

    protected $fillable = [
        'name_ar',
        'name_en',
        'slug',
        'description_ar',
        'description_en',
        'full_description_ar',
        'full_description_en',
        'icon',
        'featured_image',
        'category_id',
        'category_slug',
        'meta_description',
        'is_featured',
        'is_active',
        'order'
    ];

    // Service Categories
    public const CATEGORIES = [
        'audit' => ['name_ar' => 'التدقيق والمراجعة', 'name_en' => 'Audit & Review', 'icon' => 'shield-check'],
        'tax' => ['name_ar' => 'الخدمات الضريبية', 'name_en' => 'Tax Services', 'icon' => 'calculator'],
        'corporate' => ['name_ar' => 'خدمات الشركات', 'name_en' => 'Corporate Services', 'icon' => 'building-2'],
        'advisory' => ['name_ar' => 'الاستشارات الإدارية', 'name_en' => 'Advisory Services', 'icon' => 'lightbulb'],
        'legal' => ['name_ar' => 'الاستشارات القانونية', 'name_en' => 'Legal Services', 'icon' => 'scale'],
        'advanced' => ['name_ar' => 'خدمات متقدمة', 'name_en' => 'Advanced Services', 'icon' => 'rocket'],
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Boot method for auto-generating slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name_en ?: $service->name_ar);
            }
        });
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    public function scopeByCategory($query, $categorySlug)
    {
        return $query->where('category_slug', $categorySlug);
    }

    // Accessors
    public function getNameAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->name_ar : ($this->name_en ?: $this->name_ar);
    }

    public function getDescriptionAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->description_ar : ($this->description_en ?: $this->description_ar);
    }

    public function getFullDescriptionAttribute()
    {
        return app()->getLocale() == 'ar' ? $this->full_description_ar : ($this->full_description_en ?: $this->full_description_ar);
    }

    public function getImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return asset('images/default-service.jpg');
    }

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subServices()
    {
        return $this->hasMany(SubService::class);
    }

    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'description_ar' => $this->description_ar,
            'description_en' => $this->description_en,
        ];
    }
}
