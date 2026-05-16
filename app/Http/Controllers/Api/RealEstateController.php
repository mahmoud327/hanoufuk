<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RealEstateRequest;
use App\Http\Resources\RealEstateResource;
use App\Models\RealEstate;
use App\Models\RealEstateReport;
use Illuminate\Http\Request;

class RealEstateController extends Controller
{
    // 🏡 إنشاء عقار جديد
    public function store(RealEstateRequest $request)
    {
        $user = auth()->user();

        $userPackage = $user->package;
        if (! $userPackage || $userPackage->expiry_date < now() || $userPackage->remaining_ads <= 0) {
            return responseError("انتهت صلاحية الباقة أو استهلكت جميع الإعلانات.", 403);

        }

        $userPackage->decrement('remaining_ads');

        $realEstate = RealEstate::create([
            'type'                 => $request->type,
            "user_id"              => auth()->id(),
            'price'                => $request->price,
            'phone'                => $request->phone,
            'number_of_rooms'      => $request->number_of_rooms,
            'address'              => $request->address,
            'number_of_bathrooms'  => $request->number_of_bathrooms,
            'whatsup'              => $request->whatsup,
            'lat'                  => $request->lat,
            'long'                 => $request->long,
            'advertiser_name'      => $request->advertiser_name,
            'air_conditioner_type' => $request->air_conditioner_type,
            'area'                 => $request->area,
            'area_id'              => $request->area_id,
            'email'                => $request->email,
            'description'          => [
                'en' => $request->description_en,
                'ar' => $request->description_ar,
            ],
            'title'                => [
                'en' => $request->title_en,
                'ar' => $request->title_ar,
            ],
            'city_id'              => $request->city_id,
            'category_id'          => $request->category_id,
        ]);

        // حفظ الصورة الرئيسية
        if ($request->hasFile('main_image')) {
            $realEstate->addMedia($request->file('main_image'))->toMediaCollection('main_image');
        }

        // حفظ صور إضافية
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $realEstate->addMedia($image)->toMediaCollection('images');
            }
        }

        refreshPublicStorage();
      $userPackage->decrement('remaining_ads');

        return responseSuccess([], 'added successfully');

    }

    // 📋 عرض العقارات مع الفلترة
    public function index(Request $request)
    {
        $query = RealEstate::query()
            ->active()
            ->filter($request->all());
        $real_estates = $query
            ->latest()
            ->with(['areaRelation', 'areaRelation.city', 'category'])
            ->paginate($request->paginate);

        $real_estates            = RealEstateResource::collection($real_estates)->response()->getData(true);
        $success['real_estates'] = $real_estates['data'];
        $success['meta']         = $real_estates['meta'];
        return responseSuccess($success);

    }
    // 📋 عرض العقارات مع الفلترة
    public function myRealEstate(Request $request)
    {
        $query = RealEstate::query()
            ->where('user_id', auth()->id())
            ->filter($request->all());
        $real_estates = $query
            ->latest()
            ->with(['areaRelation', 'areaRelation.city', 'category'])
            ->paginate($request->paginate);

        $real_estates            = RealEstateResource::collection($real_estates)->response()->getData(true);
        $success['real_estates'] = $real_estates['data'];
        $success['meta']         = $real_estates['meta'];
        return responseSuccess($success);

    }
    public function show($id)
    {
        $real_estate = RealEstate::find($id);
        $real_estate->increment('views');
        return responseSuccess($real_estate);

    }
    public function realEstateReport(Request $request)
    {
        RealEstateReport::create([
            'user_id'        => auth()->id(),
            'notes'          => $request->notes,
            "real_estate_id" => $request->real_estate_id,
        ]);
        return responseSuccess([], 'send successfully');

    }
    public function destroy($id)
    {
        $real_estate = RealEstate::find($id);
        $real_estate->delete();
        return responseSuccess([], 'delete successfully');

    }
}
