<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'price' => (float) $this->price,
            'price_formatted' => $this->formattedShekelPrice(),
            'price_grains' => $this->priceInGrains(),
            'copper_grade' => $this->copper_grade,
            'weight_gram' => $this->weight_gram,
            'stock_qty' => $this->stock_qty,
            'image_url' => $this->image_url,
            'featured' => $this->featured,
            'category' => CategoryResource::make($this->whenLoaded('category')),
        ];
    }
}
