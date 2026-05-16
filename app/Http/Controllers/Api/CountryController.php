<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CountryResource;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;

class CountryController extends Controller
{

    public function index()
    {

        $countries = CountryResource::collection(Country::get());
        return responseSuccess($countries);
    }

    public function getStates(Request $request)
    {
        $cities = State::when($request->country_id,function($q)use($request){
            $q->where('country_id',$request->country_id);
        })->get();
        return responseSuccess($cities);

    }
    public function getCities(Request $request)
    {
        $cities = City::when($request->state_id,function($q)use($request){
            $q->where('state_id',$request->state_id);
        })->get();
        return responseSuccess($cities);

    }



}
