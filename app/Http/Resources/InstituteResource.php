<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use DB;
class InstituteResource extends JsonResource

{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $images = DB::table('media')
            ->where('model_type', \App\Models\Institute::class)
            ->where('model_id', $this->id)
            ->where('collection_name', 'galary')
            ->pluck('file_name')
            ->toArray();
            
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            "country"        => CountryResource::make($this->whenLoaded('country')),
                        "category"        => CategoryResource::make($this->whenLoaded('category')),
                        "offer_price"=>$this->offer_price??0,
                        "price"=>$this->price,
                        "discount" => $this->offer_price
    ? ($this->price - $this->offer_price)
    : 0,
    "discount_percent" => $this->offer_price
    ? round((($this->price - $this->offer_price) / $this->price) * 100)
    : 0,
    "offer_desc"=>$this->offer_desc,
    "study_duration"=>$this->study_duration,


            "city"        => CountryResource::make($this->whenLoaded('city')),
            'about'          => $this->about,
            'about_country'  => $this->about_country,
'airport_pickups' => AirportPickupResource::collection($this->airportPickups),

            'courses'        => CourseResource::collection($this->courses),
            'housings'       => HousingResource::collection($this->housings),
            'insurances'     => InsuranceResource::collection($this->insurances),
            'accreditations' => AccreditationResource::collection($this->accreditations),
            'features'       => FeatureResource::collection($this->features),

            'main_image'     => $this->getFirstMediaUrl('main_image'),
'gallery' => collect($images)
                ->map(fn($file) => asset('storage/galary/' . $file)),
                ];
    }
}
