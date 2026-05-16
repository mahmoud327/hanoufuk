<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageReource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'ad_limit'    => $this->ad_limit,
            'expiry_date' => $this->expiry_date,
            'features'    => FeatureReource::collection($this->features ?? [])
        ];
    }
}
