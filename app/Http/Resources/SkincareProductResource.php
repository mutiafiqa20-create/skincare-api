<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkincareProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'brand_id' => $this->brand_id,
            'name' => $this->name,
            'product_type' => $this->product_type,
            'skin_type' => $this->skin_type,
            'price' => $this->price,
            'stock' => $this->stock,
            'description' => $this->description,
            'brand' => new BrandResource(
                $this->whenLoaded('brand')
            ),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}