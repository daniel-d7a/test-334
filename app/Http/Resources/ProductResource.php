<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "price" => $this->original_price,
            "sale_price" => $this->sale_price,
            "discount" => $this->when(isset($this->sale_price), ($this->original_price - $this->sale_price) / 100, 0),
            "stock" => $this->stock,
            "description" => $this->description,
            "image_path" => $this->image_path,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            "user" => new UserResource($this->user)
            // "user" => new UserResource($this->whenLoaded("user"))
        ];
    }
}
