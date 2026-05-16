<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TripItemResource;
use App\Models\TripItem;
use Illuminate\Http\Request;

class TripItemController extends Controller
{


public function index(Request $request)
{
    $trips = TripItem::query()
        ->when($request->category_id, function ($q) use ($request) {
            $q->where('trip_category_id', $request->category_id);
        })
        ->when($request->month, function ($q) use ($request) {
            $q->where('month', $request->month);
        })
                ->when($request->trip_id, function ($q) use ($request) {
            $q->whereHas('trips', function ($q2) use ($request) {
                $q2->where('trips.id', $request->trip_id);
            });
        })

        ->when($request->from_day, function ($q) use ($request) {
            $q->where('days_from', '>=', $request->from_day);
        })
        ->when($request->to_day, function ($q) use ($request) {
            $q->where('days_to', '<=', $request->to_day);
        })
        ->with('category')
        ->paginate($request->paginate ?? 15);

    $trips = TripItemResource::collection($trips)
        ->response()
        ->getData(true);

    return responseSuccess([
        'trips' => $trips['data'],
        'meta'  => $trips['meta'],
    ]);
}





}
