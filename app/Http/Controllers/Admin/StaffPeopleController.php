<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SalonService;
use App\Models\SalonStaffPeople;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class StaffPeopleController extends Controller
{
    public function index(Request $request, $id = null)
    {
        // dd(auth()->user()->salon_id)
        if (auth()->user()->hasRole('salon')) {
            $items = SalonStaffPeople::where('salon_id', auth()->user()->salon_id)->latest()->get();
        } else {
            $items = SalonStaffPeople::latest()->get();
        }

        // الأقسام الرئيسية فقط
        $categories = Service::query()
            ->whereRelation('SalonService', 'salon_id', auth()->user()->salon_id)
            ->where('parent_id', 0)
            ->get();

        return view('staff-peoples.index', compact('items', 'categories'));
    }

// جلب الخدمات الفرعية
    public function getSubServices($categoryId)
    {
        $subServices = Service::where('parent_id', $categoryId)->get();
        return response()->json($subServices);
    }

// جلب الأنواع

    public function getTypes($serviceId)
    {

        $types = SalonService::where('sub_service_id', $serviceId)
            ->where('salon_id', auth()->user()->salon_id)
            ->get(['id', 'type']);

        return response()->json($types);
    }

    public function store(Request $request, $id = null)
    {
        $staffPeople           = new SalonStaffPeople();
        $staffPeople->salon_id = auth()->user()->salon_id;
        $staffPeople->name     = $request->name;
       $staffPeople->service_id = $request->main_service_id;

        $subServicesValues     = [];

        if (! empty($request->sub_services)) {
            $subServicesArray = json_decode($request->sub_services, true);

            if (is_array($subServicesArray)) {
                $subServicesValues = array_map(function ($item) {
                    return $item['value'] ?? ''; // حطت شرط لو القيمة مش موجودة
                }, $subServicesArray);

                // ممكن كمان نفلتر القيم الفاضية لو عايز
                $subServicesValues = array_filter($subServicesValues, fn($val) => ! empty($val));
            }
        }

        $staffPeople->types = implode(', ', $subServicesValues);
        $staffPeople->save();
        if ($request->hasFile('image')) {
            $staffPeople->clearMediaCollection('staffPeoples');
            $staffPeople->addMedia($request->file('image'))->toMediaCollection('staffPeoples');
        }

        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        SalonStaffPeople::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $staffPeople             = SalonStaffPeople::findOrFail($id);
        $staffPeople->salon_id   = auth()->user()->salon_id;
        $staffPeople->name       = $request->name;
        $staffPeople->service_id = $request->main_service_id;

        $subServicesValues = [];

        if (! empty($request->sub_services)) {
            $subServicesArray = json_decode($request->sub_services, true);

            if (is_array($subServicesArray)) {
                $subServicesValues = array_map(function ($item) {
                    return $item['value'] ?? ''; // لو مش موجودة القيمة يرجع فراغ
                }, $subServicesArray);

                // فلتر القيم الفاضية
                $subServicesValues = array_filter($subServicesValues, fn($val) => ! empty($val));
            }
        }

        // حفظ الأنواع ك string مفصول بفواصل
        $staffPeople->types = implode(', ', $subServicesValues);

        $staffPeople->save();

        if ($request->hasFile('image')) {
            $staffPeople->clearMediaCollection('staffPeoples');
            $staffPeople->addMedia($request->file('image'))->toMediaCollection('staffPeoples');
        }

        return back()->with('message', __('lang.data_saved'));
    }

}
