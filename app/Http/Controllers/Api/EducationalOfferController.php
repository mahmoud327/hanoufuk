<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EducationalOfferResource;
use App\Models\EducationalOffer;
use Illuminate\Http\Request;

class EducationalOfferController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $offers = EducationalOffer::latest()->paginate($perPage);

        return responseSuccess([
            'data' => EducationalOfferResource::collection($offers->items()),
            'meta' => [
                'current_page' => $offers->currentPage(),
                'last_page'    => $offers->lastPage(),
                'per_page'     => $offers->perPage(),
                'total'        => $offers->total(),
            ],
        ]);
    }
}
