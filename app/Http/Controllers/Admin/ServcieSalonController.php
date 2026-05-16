<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\SalonService;
use App\Models\SalonServiceHour;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
class ServcieSalonController extends Controller
{
    public function index(Request $request, $id = null)
    {
        if (auth()->user()->hasRole('salon')) {
            $items = SalonService::latest()
                ->where('salon_id', auth()->user()->salon_id)
                ->with('service')
                ->get();
        } else {
            $items = SalonService::latest()
                ->with('service')
                ->get();
        }
        $services = Service::where('parent_id', '!=', 0)->get();
        return view('salon-services.index', compact('items', 'services'));
    }
    public function store(Request $request, $id = null)
    {
        $serivce = SalonService::where('salon_id', auth()->user()->salon_id)
            ->where('type', $request->type)
            ->where('sub_service_id', $request->service_id)
            ->first();
        if ($serivce) {
            return back()->with('error', __('lang.data_errord_services'));
        }
        $service                       = Service::find($request->service_id);
        $salon_service                 = new SalonService();
        $salon_service->price          = $request->price;
        $salon_service->time           = $request->time;
        $salon_service->duration       = $request->duration;
        $salon_service->type           = $request->type;
        $salon_service->service_id     = $service->parent_id;
        $salon_service->sub_service_id = $request->service_id;
        $salon_service->salon_id       = auth()->user()->salon_id;
        $salon_service->save();

        if ($request->has('service_hours')) {
            foreach ($request->service_hours as $day => $hours) {
                SalonServiceHour::create([
                    'salon_service_id' => $salon_service->id,
                    'day'              => ucfirst($day),
                    'from'             => $hours['from'] ?? null,
                    'to'               => $hours['to'] ?? null,
                    'on_off'           => isset($hours['on_off']) ? 1 : 0,
                ]);
            }
        }

        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        SalonService::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function create()
    {
        $parentServiceIds = Salon::where('user_id', auth()->id())
            ->pluck('service_ids')
            ->flatten()
            ->unique()
            ->toArray();

        $services = Service::whereIn('parent_id', $parentServiceIds)->get();

        return view('salon-services.create', compact('services'));
    }

    public function edit($id)
    {
        $parentServiceIds = Salon::where('user_id', auth()->id())
            ->pluck('service_ids')
            ->flatten()
            ->unique()
            ->toArray();

        $services = Service::whereIn('parent_id', $parentServiceIds)->get();

        $salonService = SalonService::with('serviceHours')->findOrFail($id);

        return view('salon-services.edit', compact('services', 'salonService'));
    }
    public function update(Request $request, $id)
    {

        $salonService = SalonService::findOrFail($id);

        $existingService = SalonService::where('salon_id', auth()->user()->salon_id)
            ->where('type', $request->type)
            ->where('sub_service_id', $request->service_id)
            ->where('id', '!=', $id) // 🔴 لا تأخذ نفس السجل الحالي بعين الاعتبار
            ->first();

        if ($existingService) {
            return back()->with('error', __('lang.data_errord_services'));
        }

        // تحديث بيانات الخدمة
        $salonService->update([
            'price'          => $request->price,
            'duration'       => $request->duration,
            'type'           => $request->type,
            'sub_service_id' => $request->service_id,
        ]);

        // تحديث أوقات الخدمة لكل يوم
        foreach ($request->service_hours as $day => $hours) {
            $serviceHour = SalonServiceHour::updateOrCreate(
                [
                    'salon_service_id' => $salonService->id,
                    'day'              => ucfirst($day),
                ],
                [
                    'from'                => $hours['from'] ?? null,
                    'to'                  => $hours['to'] ?? null,
                    'on_off'              => isset($hours['on_off']) ? 1 : 0,
                    'on_off_stop_booking' => $hours['on_off_stop_booking'] ?? null,
                ]
            );

            // 🧹 احذف الفترات القديمة
            $serviceHour->closures()->delete();

            // 🆕 حفظ الفترات الجديدة
            if (isset($hours['closed_slots'])) {
                foreach ($hours['closed_slots'] as $slot) {
                    $serviceHour->closures()->create([
                        'closed_from' => $slot['from'],
                        'closed_to'   => $slot['to'],
                    ]);
                }
            }
        }

        return back()->with('message', __('lang.data_updated'));
    }
    public function getTypes($serviceId)
    {

        $types = SalonService::where('sub_service_id', $serviceId)
            ->where('salon_id', auth()->user()->salon_id)
            ->get(['id', 'type']);

        return response()->json($types);
    }

}
