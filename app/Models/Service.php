<?php

namespace App\Models;

use Laravel\Scout\Searchable;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use Searchable, HasTranslations;

    protected $guarded = [];

    protected $translatable = ['name', 'description', 'full_description', 'meta_description'];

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
