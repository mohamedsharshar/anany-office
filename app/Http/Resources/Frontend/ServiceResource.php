<?php

namespace App\Http\Resources\Frontend;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name_ar,
            'name_en' => $this->name_en,
            'description' => $this->description_ar,
            'description_en' => $this->description_en,
            'full_description' => $this->full_description_ar,
            'full_description_en' => $this->full_description_en,
            'icon' => $this->icon,
            'order' => $this->order,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
        ];
    }
}
