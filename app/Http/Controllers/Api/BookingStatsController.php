<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Institute;
use App\Models\Country;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingStatsController extends Controller
{
public function all()
{
    $institutes = Institute::with(['country','city'])->get();

    $result = $institutes->map(function ($institute) {
        return [
            'institute_id'   => $institute->id,
            'institute_name' => $institute->name,
            
            'country_id'     => $institute->country?->id,
            'country_name'   => $institute->country?->name,
            'country_image'  => $institute->country 
                                ? asset('vendor/blade-flags/country-'.strtolower($institute->country->code).'.svg')
                                : null,

            'city_id'        => $institute->city?->id,
            'city_name'      => $institute->city?->name,
        ];
    });

    return responseSuccess($result, 'data loaded successfully');
}



}


