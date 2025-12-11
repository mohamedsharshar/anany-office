<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentOpportunity extends Model
{
    protected $fillable = [
        'title_ar',
        'title_en',
        'slug',
        'description_ar',
        'description_en',
        'full_analysis_ar',
        'full_analysis_en',
        'sector_ar',
        'sector_en',
        'investment_type',
        'initial_investment',
        'expected_roi_percentage',
        'roi_period_years',
        'risk_level',
        'featured_image',
        'gallery',
        'financial_summary',
        'is_featured',
        'is_active',
        'published_at'
    ];

    protected $casts = [
        'gallery' => 'array',
        'financial_summary' => 'array',
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];
}
