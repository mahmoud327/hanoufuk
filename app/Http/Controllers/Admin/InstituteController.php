<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accreditation;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Course;
use App\Models\Feature;
use App\Models\Institute;
use App\Models\InstituteAirportPickup;
use App\Models\InstituteHousing;
use App\Models\InstituteInsurance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InstituteController extends Controller
{
    public function index()
    {
        $institutes = Institute::latest()->paginate(10);
        return view('institutes.index', compact('institutes'));
    }

    public function create()
    {
        $countries      = Country::get();
        $categories     = Category::where('id',13)->get();
        $cities         = City::get();
        $features       = Feature::get();
        $accreditations = Accreditation::get(['id', 'name']);
        $housings       = InstituteHousing::get(['id', 'title']);
        $insurances     = InstituteInsurance::get(['id', 'title']);
        $pickups        = InstituteAirportPickup::get(['id', 'title']);
        $courses        = Course::get(['id', 'title']);

        return view('institutes.create', compact(
            'countries',
            'categories',
            'cities',
            'features',
            'accreditations',
            'courses',
            'housings',
            'insurances',
            'pickups'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name.ar'          => 'required',
            'name.en'          => 'nullable',
                   'description.ar'          => 'nullable',
            'description.en'          => 'nullable',
            'city_id'          => 'nullable',
            'about.ar'         => 'required',
            'about.en'         => 'nullable',
            'about_country.ar' => 'required',
            'about_country.en' => 'nullable',
            'country_id'       => 'required',
            'category_id'      => 'required',
            'features'         => 'array',
            "start_date"=>"nullable",
            "study_duration"=>"nullable",
            "price"=>"nullable",
            "offer_price"=>"nullable",
            "offer_desc"=>"nullable",
            
            'accreditations'   => 'array',
        ]);

        $institute = Institute::create($data);

        // Main Image
        if ($request->hasFile('main_image')) {
            $institute->addMediaFromRequest('main_image')
                ->toMediaCollection('main_image');
                refreshPublicStorage();
        }

        if ($request->uploaded_images) {
            $base64Images = json_decode($request->uploaded_images, true);
            foreach ($base64Images as $base64) {
                DB::table('media')->insert([
                    'name'            => $base64,          // استخدام اسم الصورة المحفوظة
                    'file_name'       => $base64,          // استخدام اسم الصورة المحفوظة
                    'model_type'      => Institute::class, // نوع النموذج
                    'model_id'        => $institute->id,   // معرف النموذج
                    'collection_name' => 'galary',         // اسم المجموعة
                    'disk'            => 'public',         // نوع التخزين
                    'size'            => strlen($base64),  // حجم الصورة
                                                           // تاريخ التحدي
                ]);

            }
            
                            refreshPublicStorage();


        }

        $institute->features()->sync($request->features);
        $institute->accreditations()->sync($request->accreditations);
        $institute->insurances()->sync($request->insurances);
        $institute->airportPickups()->sync($request->pickups);
if ($request->has('courses')) {
    foreach ($request->courses as $course) {
        DB::table('institute_courses')->insert([
            'institute_id' => $institute->id,
            'title'        => json_encode([
                'ar' => $course['title']['ar'],
                'en' => $course['title']['en'] ?? null,
            ]),
            
                        'description'        => json_encode([
                'ar' => $course['description']['ar'],
                'en' => $course['description']['en'] ?? null,
                            ]),
            'price'        => $course['price'],
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }
}
        $institute->housings()->sync($request->housings);

        return redirect()->route('institutes.index')
            ->with('success', __('lang.Data saved successfully'));
    }

    public function show($id)
    {
        $institute = Institute::with([
            'courses',
            'housings',
            'insurances',
            'features',
            'accreditations',
            'airportPickups',
        ])->findOrFail($id);

        return view('institutes.show', compact('institute'));
    }

    public function edit($id)
    {
        $institute      = Institute::with(['features', 'accreditations', 'housings', 'insurances', 'courses', 'airportPickups'])->findOrFail($id);
        $categories     = Category::where('id',13)->get();
        $countries      = Country::get();
        $features       = Feature::get();
                $cities         = City::get();

        $accreditations = Accreditation::get(['id', 'name']);
        $courses        = Course::get(['id', 'title']);
        $housings       = InstituteHousing::get(['id', 'title']);
        $insurances     = InstituteInsurance::get(['id', 'title']);
        $pickups        = InstituteAirportPickup::get(['id', 'title']);

        return view('institutes.edit', compact(
            'institute', 'categories', 'countries', 'features', 'accreditations',
            'housings', 'insurances', 'pickups', 'courses','cities'
        ));
    }

    public function update(Request $request, $id)
    {
        $institute = Institute::findOrFail($id);

        $institute->update($request->all());

        if ($request->hasFile('main_image')) {
            $institute->clearMediaCollection('main_image');
            $institute->addMediaFromRequest('main_image')
                ->toMediaCollection('main_image');
                                refreshPublicStorage();

        }

        $institute->features()->sync($request->features);
        $institute->accreditations()->sync($request->accreditations);
        $institute->insurances()->sync($request->insurances);
        $institute->airportPickups()->sync($request->pickups);
// Update Courses

if ($request->has('courses')) {
    DB::table('institute_courses')
    ->where('institute_id', $institute->id)
    ->delete();



    foreach ($request->courses as $course) {
        DB::table('institute_courses')->insert([
            'institute_id' => $institute->id,
            'title'        => json_encode([
                'ar' => $course['title']['ar'],
                'en' => $course['title']['en'] ?? null,
            ]),
                 'description'        => json_encode([
                'ar' => $course['description']['ar'],
                'en' => $course['description']['en'] ?? null,
            ]),
            'price'        => $course['price'],
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }
}
        $institute->housings()->sync($request->housings);

      if ($request->has('uploaded_images')) {
    $uploadedImages = json_decode($request->uploaded_images, true);

    // جلب الصور الحالية في قاعدة البيانات
    $existingImages = DB::table('media')
        ->where('model_type', Institute::class)
        ->where('model_id', $institute->id)
        ->where('collection_name', 'galary')
        ->pluck('file_name')
        ->toArray();

    foreach ($uploadedImages as $imageName) {
        // لو الصورة موجودة قبل كده، متضيفهاش
        if (!in_array($imageName, $existingImages)) {
            DB::table('media')->insert([
                'name'            => $imageName,
                'file_name'       => $imageName,
                'model_type'      => Institute::class,
                'model_id'        => $institute->id,
                'collection_name' => 'galary',
                'disk'            => 'public',
                'size'            => strlen($imageName),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
                        refreshPublicStorage();

    }
}


        return redirect()->route('institutes.index')
            ->with('success', __('lang.Updated successfully'));
    }

      public function destroy($id)
    {
     $Institute=   Institute::findOrFail($id);
      $Institute->delete();
        return back()->with('success', __('lang.data_deleted'));
    }
    public function uploadGallery(Request $request)
    {
        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path             = $image->store('galary', 'public');
                $uploadedImages[] = basename($path); // إرجاع اسم الملف المحفوظ فقط
            }
        }

        return response()->json([
            'message' => 'Images uploaded successfully.',
            'paths'   => $uploadedImages, // إرجاع مسارات الصور المرفوعة
        ]);
    }
    public function deleteGallery(Request $request)
    {
        $fileName = $request->file_name;

        // حذف من storage
        Storage::disk('public')->delete("galary/{$fileName}");

        // حذف من قاعدة البيانات
        DB::table('media')->where([
            ['file_name', '=', $fileName],
            ['model_type', '=', Institute::class],
            ['model_id', '=', $request->institute_id],
            ['collection_name', '=', 'galary'],
        ])->delete();

        return response()->json(['message' => 'Image deleted successfully.']);
    }

}
