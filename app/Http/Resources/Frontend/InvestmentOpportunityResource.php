<?php

namespace App\Http\Resources\Frontend;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvestmentOpportunityResource extends JsonResource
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
            'investment_amount' => $this->investment_amount,
            'expected_return' => $this->expected_return,
            'investment_period' => $this->investment_period,
            'risk_level' => $this->risk_level,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'display_order' => $this->display_order,
            'image' => $this->when($this->hasMedia('featured_image'), function () {
                return $this->getFirstMediaUrl('featured_image');
            }),
        ];
    }
}
