<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InstituteOfferResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,

            'title' => $this->title,
            'description' => $this->description,

            'prices' => [
                'old' => $this->old_price,
                'new' => $this->new_price,
            ],

            'duration' => [
                'weeks' => $this->duration_weeks,
                'hours_per_week' => $this->hours_per_week,
            ],

            'course_type' => $this->course_type,
            'housing_type' => $this->housing_type,

            'date' => [
                'start' => $this->start_date,
                'end'   => $this->end_date,
            ],


            'institute' => [
                'id' => $this->institute->id,
                'name' => $this->institute->name,
                'description' => $this->institute->about,
                'country' => CountryResource::make($this->institute->country),
                'category' => CategoryResource::make($this->institute->category),
                'city' => CityResource::make($this->institute->city),
                'housings' => HousingResource::collection($this->institute->housings),
                            'about_country'  => $this->institute->about_country,


            ],

            'courses' => CourseResource::collection($this->courses),
            'features' => FeatureResource::collection($this->features),

            'main_image' => $this->getFirstMediaUrl('main_image'),
            'gallery' => $this->getMedia('gallery')->map->getUrl(),
        ];
    }
}
