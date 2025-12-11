<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industry extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'slug',
        'description_ar',
        'description_en',
        'image',
        'icon',
        'icon_type',
        'our_experience_ar',
        'our_experience_en',
        'is_active',
        'order'
    ];

    public function projects()
    {
        return $this->hasMany(Achievement::class, 'client_industry_id');
    }
}
