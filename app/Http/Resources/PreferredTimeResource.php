<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PreferredTimeResource extends JsonResource
{
 public function toArray($request): array
{
    return [
        'id' => $this->id,
        'from' => $this->from,
        'to' => $this->to,
        'from_label' => $this->from_label,
        'to_label' => $this->to_label,
        'label' => $this->from_label . ' - ' . $this->to_label, // يعرض جنب بعض
    ];
}

}
