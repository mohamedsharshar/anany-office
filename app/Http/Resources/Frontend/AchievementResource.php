<?php

namespace App\Http\Resources\Frontend;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AchievementResource extends JsonResource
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
            'title' => $this->title,
            'title_en' => $this->title_en,
            'description' => $this->description,
            'description_en' => $this->description_en,
            'achievement_date' => $this->achievement_date?->format('Y-m-d'),
            'achievement_date_formatted' => $this->achievement_date?->translatedFormat('d F Y'),
            'category' => $this->category,
            'is_featured' => $this->is_featured,
            'image' => $this->when($this->hasMedia('featured_image'), function () {
                return $this->getFirstMediaUrl('featured_image');
            }),
        ];
    }
}
