<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AreaResource;
use App\Http\Resources\CityResource;
use App\Http\Resources\StateResource;
use App\Http\Resources\UserResource;
use App\Models\Area;
use App\Models\City;
use App\Models\State;
use App\Models\User;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AreaController extends Controller
{
    public function index(Request $request)
    {
        $states=Area::latest()
          ->with('city')
        ->when($request->city_id,function($q) use($request){
            $q->where('city_id',$request->city_id);
        })->get();
        return responseSuccess( AreaResource::collection($states));
    }
}
