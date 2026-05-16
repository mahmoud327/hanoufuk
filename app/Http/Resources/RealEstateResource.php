<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RealEstateResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                   => $this->id,
            'type'                 => $this->type,
            'price'                => $this->price,
            'phone'                => $this->phone,
            'number_of_rooms'      => $this->number_of_rooms,
'address' => trim(
    ($this->city?->name ? $this->city->name . ', ' : '') .
    ($this->areaRelation?->name ?? '')
),
            'number_of_bathrooms'  => $this->number_of_bathrooms,
            'whatsup'              => $this->whatsup,
            'lat'                  => $this->lat,
            "end_date"=>"2025-11-05",

            'long'                 => $this->long,
            'advertiser_name'      => $this->advertiser_name,
            "category"             => CategoryResource::make($this->whenLoaded('category')),
            "area"                 => AreaResource::make($this->whenLoaded('areaRelation')),
            "views"                => $this->views,
           "status"               =>$this->is_active,


            'air_conditioner_type' => $this->air_conditioner_type,
            'area_text'            => $this->area,
            'is_distinguished'     => $this->is_distinguished,

            'email'                => $this->email,

            'title_ar'             => $this->getTranslation('title', 'ar'),
            "title"                => $this->title,
            'title_en'             => $this->getTranslation('title', 'en'),

            'description_ar'       => $this->getTranslation('description', 'ar'),
            "description"          => $this->description,
            'description_en'       => $this->getTranslation('description', 'en'),

            'city_id'              => $this->city_id,
            'category_id'          => $this->category_id,
            'main_image'           => $this->getFirstMediaUrl('main_image'),
            'images'               => $this->getMedia('images')->map(function ($media) {
                return $media->getFullUrl();
            }),
            'created_at'           => $this->created_at->toDateTimeString(),
        ];
    }
}
