<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'hours'          => $this->hours,
            'price'          => $this->price,
            'is_new'         => (bool) $this->is_new,
            'description'    => $this->description,
            'duration_weeks' => $this->duration_weeks,

            'image_url'      => $this->image,
'created_at' => optional($this->created_at)->format('Y-m-d'),
        ];
    }
}
