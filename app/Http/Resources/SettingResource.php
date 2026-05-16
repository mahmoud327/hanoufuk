<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray($request)
    {
        // كل الإعدادات group by key => value[lang]
        $data = [];
        foreach ($this->resource as $item) {
            $data[$item->key] = $item->getTranslation('value', app()->getLocale());
        }

        return [
            'facebook'   => $data['facebook_link'] ?? null,
            'instagram'  => $data['instagram_link'] ?? null,
            'whatsapp'   => $data['whatsapp_number'] ?? null,

            'terms'      => $data['terms'] ?? null,
            'about_us'   => $data['about_us'] ?? null,
            'privacy'    => $data['privacy'] ?? null,
        ];
    }
}
