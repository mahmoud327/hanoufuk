<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EducationalTripResource;
use App\Models\EducationalTrip;
use Illuminate\Http\Request;

class EducationalTripController extends Controller
{
  public function index(Request $request)
{
    $perPage = $request->integer('per_page', 10);

    $query = EducationalTrip::query();

    // 🔍 search عربي وإنجليزي
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            // title
            $q->orWhere('title->ar', 'LIKE', "%$search%");
            $q->orWhere('title->en', 'LIKE', "%$search%");

            // description
            $q->orWhere('description->ar', 'LIKE', "%$search%");
            $q->orWhere('description->en', 'LIKE', "%$search%");

            // location (مش translatable)
            $q->orWhere('location', 'LIKE', "%$search%");
        });
    }

    $trips = $query->latest()->paginate($perPage);

    return responseSuccess([
        'data' => EducationalTripResource::collection($trips->items()),
        'meta' => [
            'current_page' => $trips->currentPage(),
            'last_page'    => $trips->lastPage(),
            'per_page'     => $trips->perPage(),
            'total'        => $trips->total(),
        ],
    ]);
}

}
