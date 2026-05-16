<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EducationalCourseResource   extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->getTranslation('title', app()->getLocale()),
            'description' => $this->getTranslation('description', app()->getLocale()),
            'price'       => $this->price,
            'discount'    => $this->discount,
            'is_new'      => $this->is_new,
            'image'       => $this->image_url,
        ];
    }
}
