<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EducationalConsultationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                => $this->id,
            'title'             => $this->getTranslation('title', app()->getLocale()),
            'description'       => $this->getTranslation('description', app()->getLocale()),
            'specialist_name'   => $this->specialist_name,
            'specialist_job_title' => $this->specialist_job_title,
            'is_free'           => $this->is_free,
            'image'             => $this->image_url,
        ];
    }
}
