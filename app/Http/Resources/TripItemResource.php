<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TripItemResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'tagline' => $this->tagline,
            'description' => $this->description,
            'days_from' => $this->days_from,
            'days_to' => $this->days_to,
            'month' => $this->month,
            'price' => $this->price,
            'status' => $this->status,
            "category_id"=>3,
            'rating' => 2,
            'image' => $this->image,
            'category' => new TripCategoryResource($this->whenLoaded('category')),
        ];
    }
}
