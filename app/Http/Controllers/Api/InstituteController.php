<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InstituteResource;
use App\Http\Resources\TripResource;
use App\Models\Institute;
use App\Models\Trip;
use Illuminate\Http\Request;

class InstituteController extends Controller
{



public function index(Request $request)
{
    $institutes = Institute::query()
          ->where('offer_price',null)
        ->when($request->study_duration, function ($q) use ($request) {
            $q->where('study_duration', $request->study_duration);
        })

        ->when($request->start_date, function ($q) use ($request) {
            $q->whereDate('start_date', $request->start_date);
        })

        // 🔍 البحث بالاسم عربي وإنجليزي
        ->when($request->name, function ($q) use ($request) {
            $search = $request->name;

            $q->where(function ($qq) use ($search) {

                // name
                $qq->orWhere("name->ar", 'LIKE', "%$search%");
                $qq->orWhere("name->en", 'LIKE', "%$search%");

                // about
                $qq->orWhere("about->ar", 'LIKE', "%$search%");
                $qq->orWhere("about->en", 'LIKE', "%$search%");

                // about_country
                $qq->orWhere("about_country->ar", 'LIKE', "%$search%");
                $qq->orWhere("about_country->en", 'LIKE', "%$search%");
            });
        })

        ->when($request->city_id, function ($q) use ($request) {
            $q->where('city_id', $request->city_id);
        })

        ->when($request->country_id, function ($q) use ($request) {
            $q->where('country_id', $request->country_id);
        })

        ->paginate($request->paginate ?? 10);

    $trips = InstituteResource::collection($institutes)
        ->response()
        ->getData(true);

    return responseSuccess([
        'institutes' => $trips['data'],
        'meta'       => $trips['meta'],
    ]);
}
public function offers(Request $request)
{

  $institutes = Institute::query()
         ->where('offer_price',"!=",null)
        ->when($request->study_duration, function ($q) use ($request) {
            $q->where('study_duration', $request->study_duration);
        })

        ->when($request->start_date, function ($q) use ($request) {
            $q->whereDate('start_date', $request->start_date);
        })

        // 🔍 البحث بالاسم عربي وإنجليزي
        ->when($request->name, function ($q) use ($request) {
            $search = $request->name;

            $q->where(function ($qq) use ($search) {

                // name
                $qq->orWhere("name->ar", 'LIKE', "%$search%");
                $qq->orWhere("name->en", 'LIKE', "%$search%");

                // about
                $qq->orWhere("about->ar", 'LIKE', "%$search%");
                $qq->orWhere("about->en", 'LIKE', "%$search%");

                // about_country
                $qq->orWhere("about_country->ar", 'LIKE', "%$search%");
                $qq->orWhere("about_country->en", 'LIKE', "%$search%");
            });
        })

        ->when($request->city_id, function ($q) use ($request) {
            $q->where('city_id', $request->city_id);
        })

        ->when($request->country_id, function ($q) use ($request) {
            $q->where('country_id', $request->country_id);
        })

        ->paginate($request->paginate ?? 10);

    $trips = InstituteResource::collection($institutes)
        ->response()
        ->getData(true);

    return responseSuccess([
        'institutes' => $trips['data'],
        'meta'       => $trips['meta'],
    ]);

}


    public function show($id)
{
    // جلب المعهد بكل العلاقات
    $institute = Institute::with([
        'country',
        'city',
        'airportPickups',
        'courses',
        'category',
        'housings',
        'insurances',
        'accreditations',
        'features',
        'media' // لو انت عايز تجيب كل الميديا دفعة واحدة
    ])->findOrFail($id);

    // تحويله للـResource
    return responseSuccess(new InstituteResource($institute));
}




}
