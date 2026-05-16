<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class RealEstateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'type' => 'nullable|string',
            'price' => 'nullable|numeric',
            'phone' => 'nullable|string',
            'number_of_rooms' => 'nullable|string',
            'address' => 'nullable|string',
            'number_of_bathrooms' => 'nullable|string',
            'whatsup' => 'nullable|string',
            'lat' => 'nullable|string',
            'long' => 'nullable|string',
            'advertiser_name' => 'nullable|string',
            'air_conditioner_type' => 'nullable|string',
            'area' => 'nullable|string',
            'is_distinguished' => 'nullable|boolean',
            'email' => 'nullable|email',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'more_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
        ];
    }
}
