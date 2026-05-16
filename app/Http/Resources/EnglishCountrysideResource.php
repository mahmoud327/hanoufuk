<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EnglishCountrysideResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,          // يرجع كل الترجمات
            'category_id' => $this->category_id,
            'category_name' => $this->category?->title ?? null,
            'image'       => $this->getFirstMediaUrl('countryside_image'),
        ];
    }
}
