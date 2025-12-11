<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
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

    public function industry()
    {
        return $this->belongsTo(Industry::class, 'client_industry_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
