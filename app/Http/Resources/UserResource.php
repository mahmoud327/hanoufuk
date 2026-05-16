<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fullname' => $this->fullname,
            'is_active' => $this->is_active,
            'phone' => $this->phone,
            "phone_code"=>$this->phone_code,
            "fcm_token"=>$this->fcm_token,
            "email"=>$this->email,
            'profileImage' => $this->profile_image,
          ];
    }
}
