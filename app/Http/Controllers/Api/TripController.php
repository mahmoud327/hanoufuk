<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TripResource;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{



    public function index(Request $request)
    {
        $trips = Trip::paginate($request->paginate);

        $trips            = TripResource::collection($trips)->response()->getData(true);
        $success['trips'] = $trips['data'];
        $success['meta']          = $trips['meta'];
        return responseSuccess($success);

    }


}
