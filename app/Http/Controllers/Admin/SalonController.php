<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Salon;
use App\Models\SalonAvailableTime;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SalonController extends Controller
{
    public function index()
    {
        if (in_array('salon', auth()->user()->roles->pluck('name')->toArray())) {
            $salons = Salon::where('parent_id', auth()->user()->salon_id)->latest()->get();
        } else {
            $salons = Salon::latest()->where('parent_id',0)->get();
        }


        return view('salons.index', compact('salons'));
    }
    public function create()
    {
        $services = Service::where('parent_id', '!=', 0)->latest()->get();
        $users = User::latest()->get();
        $salons=Salon::where('parent_id',0)->latest()->get();
        $categories = Category::latest()->get();
        return view('salons.create', compact('services', 'users', 'categories','salons'));
    }
    public function show($id)
    {
        $salon = Salon::with(['services.category', 'availableTimes', 'staffPeoples', 'category'])
                    ->findOrFail($id);
        return view('salons.show', compact('salon'));
    }
    public function toggleActive($id)
{
    $salon= Salon::find($id);
    $salon->is_active = !$salon->is_active; // Toggle the active status
    $salon->save();

    return back()->with('success', 'Salon status updated successfully.');
}



    public function store(Request $request)
    {
        $salon = new Salon();
        $salon->setTranslation('name', 'en', $request->name_en)
            ->setTranslation('name', 'ar', $request->name_ar)
            ->setTranslation('description', 'en', $request->description_en)
            ->setTranslation('description', 'ar', $request->description_ar);

        if ($request->hasFile('image')) {
            $salon->clearMediaCollection('salons');
            $salon->addMedia($request->file('image'))->toMediaCollection('salons/main_image');
        }
        $salon->active = $request->active;
        $salon->category_id = $request->category_id;
        $salon->user_id = $request->user_id;
        $salon->lat = $request->latitude;
        $salon->parent_id=$request->parent_id;
        $salon->user_id=$request->user_id;
        $salon->long = $request->longitude;
        $salon->location = $request->location;
        $salon->save();
        $salon->services()->attach($request->services);
        $salon->staffPeoples()->attach($request->staffs);
        if ($request->availableTimes) {
            foreach ($request->availableTimes['day'] as $index => $day) {
                SalonAvailableTime::create([
                    'time' => $request->availableTimes['from_time'][$index] . '-' . $request->availableTimes['to_time'][$index],
                    'day' => $day,
                    'salon_id' => $salon->id,
                ]);
            }
        }
        if ($request->serviceDetails) {
            foreach ($request['serviceDetails']['service'] as $index => $serviceId) {
                $syncData[$serviceId] = [
                    'price' => $request['serviceDetails']['price'][$index],
                    'duration' => $request['serviceDetails']['duration'][$index],
                    'time' => $request['serviceDetails']['time'][$index],
                ];
            }
        }
       User::find($request->user_id)->update(['type'=>1]);
        $salon->services()->attach($syncData);

        if ($request->has('uploaded_images')) {
            $base64Images = json_decode($request->uploaded_images, true);
            foreach ($base64Images as $base64) {
                DB::table('media')->insert([
                    'name' => $base64, // استخدام اسم الصورة المحفوظة
                    'file_name' => $base64, // استخدام اسم الصورة المحفوظة
                    'model_type' => Salon::class, // نوع النموذج
                    'model_id' => $salon->id, // معرف النموذج
                    'collection_name' => 'salons', // اسم المجموعة
                    'disk' => 'public', // نوع التخزين
                    'size' => strlen($base64), // حجم الصورة
                    // تاريخ التحدي
                ]);

            }
        }

        return back()->with('message', __('lang.data_saved'));
    }
    public function edit($id)
    {
        $salon = Salon::with(['category','availableTimes','staffPeoples'])->findOrFail($id);
        $services = Service::where('parent_id', '!=', 0)->latest()->get();
        $users = User::latest()->get();
        $categories = Category::latest()->get();

        return view('salons.edit', compact('services', 'users', 'categories','salon'));

    }
    public function destroy($id)
    {
        $banner = Salon::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $banner = Salon::findOrFail($id);
        $banner->setTranslation('name', 'en', $request->name_en)
            ->setTranslation('name', 'ar', $request->name_ar)
            ->setTranslation('description', 'en', $request->description_en)
            ->setTranslation('description', 'ar', $request->description_ar);
        $banner->active = $request->active;
        $banner->location = $request->location;

        if ($request->hasFile('image')) {
            $banner->clearMediaCollection('salons');
            $banner->addMedia($request->file('image'))->toMediaCollection('salons/main_image');
        }
        $banner->save();
        return back()->with('message', __('lang.data_saved'));
    }

    public function uploadImages(Request $request)
    {
        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('salons', 'public');
                $uploadedImages[] = basename($path); // إرجاع اسم الملف المحفوظ فقط
            }
        }


        return response()->json([
            'message' => 'Images uploaded successfully.',
            'paths' => $uploadedImages, // إرجاع مسارات الصور المرفوعة
        ]);
    }

public function deleteImage(Request $request)
{
    $fileName = $request->file_name;

    // حذف من storage
    Storage::disk('public')->delete("salons/{$fileName}");

    // حذف من قاعدة البيانات
    DB::table('media')->where([
        ['file_name', '=', $fileName],
        ['model_type', '=', Salon::class],
        ['model_id', '=', auth()->user()->salon_id],
        ['collection_name', '=', 'salons'],
    ])->delete();

    return response()->json(['message' => 'Image deleted successfully.']);
}
    public function subSalons($id){
        $salons = Salon::latest()->where('parent_id',$id)->get();
        $parent_salons=Salon::whereParentId(0)->where('id','!=',$id)->get();
        return view('salons.sub-salons.index', compact('salons','id','parent_salons'));

    }
    public function storeSubSalon(Request $request ,$id){
        $salon = Salon::find($request->salon_id);

        $salon->update(['parent_id'=>$id]);
        return back();
    }

    public function deleteSubSalon($id){
        $salon = Salon::find($id);
        $salon->update(['parent_id'=>0]);
        return back();
    }

}
