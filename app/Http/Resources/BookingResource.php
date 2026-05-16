<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
public function toArray(Request $request): array
{
    $extraData = !empty($this->extra_data)
        ? ($this->extra_data['extra_data'] ?? $this->extra_data)
        : [];

    if (!empty($extraData['institutes_id'])) {
        $institute = \App\Models\Institute::find($extraData['institutes_id']);

        if ($institute) {
            $extraData['institute_name'] = $institute->name ?? null; 
            $extraData['main_image'] = $institute->getFirstMediaUrl('main_image') ?? null; 
            $extraData['gallery'] = $institute->getMedia('gallery')->map(fn($img) => $img->getUrl());

            // لو offer_price فيه قيمة، ارجع كل العلاقات جوه extra_data
            if (!empty($institute->offer_price)) {
                $extraData['airport_pickups'] = AirportPickupResource::collection($institute->airportPickups);
                $extraData['total_offer']=$institute->offer_price;
                $extraData['courses']        = CourseResource::collection($institute->courses);
                $extraData['housings']       = HousingResource::collection($institute->housings);
                $extraData['insurances']     = InsuranceResource::collection($institute->insurances);
                $extraData['accreditations'] = AccreditationResource::collection($institute->accreditations);
                $extraData['features']       = FeatureResource::collection($institute->features);
            }
        } else {
            $extraData['institute_name'] = null;
            $extraData['main_image'] = null;
            $extraData['gallery'] = [];
        }
    }
    return [
        'id'          => $this->id,
        'category'    => new CategoryResource($this->whenLoaded('category')),
        'name'        => $this->name,
        'phone'       => $this->phone,
        'email'       => $this->email,
        'file'        => $this->getFirstMediaUrl('booking_file'),
        'status'      => $this->status,
        'user_id'     => $this->user_id,
        'extra_data'  => $extraData, // كل العلاقات جوه هنا
        'created_at'  => $this->created_at->format('Y-m-d H:i'),
    ];
}


}
