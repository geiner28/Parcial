<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PhoneResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Formato exacto como aparece en la tabla de la base de datos
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'description' => $this->category->description,
                    'priority' => $this->category->priority,
                    'estado' => $this->category->estado,
                ];
            }),
            'phone_brand' => $this->phone_brand,
            'phone_model' => $this->phone_model,
            'barcode' => $this->barcode,
            'phone_price' => $this->phone_price,
            'phone_display_size' => $this->phone_display_size,
            'phone_is_smartphone' => $this->phone_is_smartphone,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
