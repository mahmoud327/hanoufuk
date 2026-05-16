<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\ContactUs;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingCreated;

class BookingController  extends Controller
{

public function index(Request $request)
{
    $query = Booking::query()
        ->where('user_id', auth()->id()
        )
        ->with('category');

    if ($request->filled('type')) {
        if ($request->type === 'current') {
            $query->whereIn('status', [0, 1]);
        } elseif ($request->type === 'past') {
            $query->whereIn('status', [2, 3, 4]);
        }
    }

    // فلترة حسب status لو تم إرساله مباشرة
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // فلترة حسب category_id لو بعتها
 if ($request->filled('category_id')) {

  
        $query->where('category_id', $request->category_id);
    
}


    // Pagination
    $bookings = $query->latest()->paginate($request->paginate ?? 10);

    $resource = BookingResource::collection($bookings)->response()->getData(true);

    $success['bookings'] = $resource['data'];
    $success['meta']     = $resource['meta'];
    $success['links']    = $resource['links'];

    return responseSuccess($success, 'all bookings');
}


public function show($id)
{
    $booking = Booking::where('user_id', auth()->id())
        ->whereHas('category')     // لازم يكون له قسم
        ->with('category')
        ->findOrFail($id);

    return responseSuccess(
        new BookingResource($booking),
        'booking details'
    );
}


public function destroy($id)
{
    $booking = Booking::where('user_id', auth()->id())
    
        ->findOrFail($id);
        $booking->delete();
      return responseSuccess([],'booking delted successfully');

}




public function store(Request $request)
{
    // فصل البيانات الأساسية عن الإضافية
    $baseFields = ['category_id', 'name', 'phone', 'email'];
    $extraData = $request->except($baseFields);

    // لو category_id بصفر خليها 9
    $categoryId = $request->category_id == 0 ? 9 : $request->category_id;

    // حفظ الحجز
    $booking = Booking::create([
        'category_id' => $categoryId,
        'name'        => $request->name,
        'phone'       => $request->phone,
        'user_id'     => auth()->id(),
        'email'       => $request->email,
        'extra_data'  => $extraData
    ]);

    if ($request->hasFile('file')) {
        // لو فيه ملف قديم امسحه
        $booking->clearMediaCollection('booking_file');

        $booking
            ->addMedia($request->file('file'))
            ->toMediaCollection('booking_file');

        refreshPublicStorage();
    }
    
    Mail::to('hanoufukapp@gmail.com')->send(new BookingCreated($booking));

    return responseSuccess([], 'booking successfully');
}

public function getSetting(Request $request)
{
    $lang = $request->header('lang', 'ar'); // default ar
    $key  = $request->query('key'); // ?key=about_us

    // لو فيه key رجع قيمة واحدة فقط
    if ($key) {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return responseError("Setting not found", 404);
        }

        return responseSuccess(
            [
                $key => $setting->getTranslation('value', $lang)
            ],
            'Setting loaded successfully'
        );
    }

    // لو ما فيه key رجع كل الإعدادات
    $settings = Setting::all()->mapWithKeys(function ($item) use ($lang) {
        return [
            $item->key => $item->getTranslation('value', $lang)
        ];
    });

    return responseSuccess(
        $settings,
        'Settings loaded successfully'
    );
}



}
