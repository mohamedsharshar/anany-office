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
            'name' => $this->name,
            'name_en' => $this->name_en,
            'short_description' => $this->short_description,
            'short_description_en' => $this->short_description_en,
            'icon' => $this->icon,
            'display_order' => $this->display_order,
            'is_featured' => $this->is_featured,
            'image' => $this->when($this->hasMedia('featured_image'), function () {
                return $this->getFirstMediaUrl('featured_image');
            }),
            'sub_services_count' => $this->sub_services_count ?? 0,
        ];
    }
}
