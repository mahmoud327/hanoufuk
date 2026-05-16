<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Salon;
use App\Models\User;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $salons = Salon::latest()->get();
        if (auth()->user()->hasRole('salon')) {
            $items = Coupon::where('salon_id', auth()->user()->salon_id)->latest()->get();
        } else if (auth()->user()->hasRole('service owner')) {
            $items = Coupon::where('service_owner_id', auth()->user()->id)->latest()->get();

        } else {
            $items = Coupon::latest()->get();
        }
        return view('coupons.index', compact('items', 'salons'));
    }

    public function store(Request $request)
    {
        $service_owner_id=null;
         $salon_id =null;

        if (auth()->user()->hasRole('salon')) {
            $salon_id = auth()->user()->salon_id;

        } else if (auth()->user()->hasRole('service owner')) {
            $service_owner_id=auth()->id();

        } else {
            $salon_id = $request->salon_id;
        }

        $code = "Glowing" . '' . rand(1000, 9999);

        $service                 = new Coupon();
        $service->discount_type  = $request->discount_type;
        $service->discount       = $request->discount;

        $service->number_of_used = $request->number_of_used;
        $service->salon_id       = $salon_id;
        $service->code           = $code;
        $service->service_owner_id=$service_owner_id;
        $service->start_date     = $request->start_date;
        $service->end_date       = $request->end_date;

        $service->setTranslation('name', 'en', $request->title_en)
            ->setTranslation('name', 'ar', $request->title_ar);
        $service->setTranslation('description', 'en', $request->description_en)
            ->setTranslation('description', 'ar', $request->description_ar);
        $service->save();
        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $admin = Coupon::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $code    = "Glowing" . '' . rand(1000, 9999);
        $service = Coupon::findOrFail($id);
        $service->setTranslation('name', 'en', $request->title_en)
            ->setTranslation('name', 'ar', $request->title_ar);
        $service->code           = $code;
        $service->number_of_used = $request->number_of_used;
        $service->salon_id       = $request->salon_id;
        $service->setTranslation('description', 'en', $request->description_en)
            ->setTranslation('description', 'ar', $request->description_ar);
        $service->discount_type = $request->discount_type;
        $service->discount      = $request->discount;
        $service->start_date    = $request->start_date;
        $service->end_date      = $request->end_date;
        $service->save();
        return back()->with('message', __('lang.data_saved'));
    }

}
