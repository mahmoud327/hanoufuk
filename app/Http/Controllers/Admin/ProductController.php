<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {

        if (!empty(auth()->user()->brand_name)) {
            $products = Product::latest()
                ->where('brand_id', auth()->user()->brand_id)
                ->with(['brand', 'category'])
                ->get();
        } else {
            $products = Product::latest()
                ->with(['brand', 'category'])
                ->get();
        }

        return view('products.index', compact('products'));
    }
    public function create()
    {
        $brands   = Brand::latest()->get();
        $services = Service::latest()->get();
        return view('products.create', compact('brands', 'services'));
    }
    public function edit($id)
    {
        $brands   = Brand::latest()->get();
        $services = Service::latest()->get();
        $product  = Product::find($id);
        return view('products.edit', compact('brands', 'services', 'product'));
    }

    public function store(Request $request)
    {
        $banner = new Product();
        $banner->setTranslation('name', 'en', $request->name_en)
            ->setTranslation('name', 'ar', $request->name_ar)
            ->setTranslation('description', 'en', $request->description_en)
            ->setTranslation('description', 'ar', $request->description_ar);
        if ($request->hasFile('image')) {
            // $banner->clearMediaCollection('images/main_image');
            $banner->addMedia($request->file('image'))->toMediaCollection('images/main_image');
        }
        $banner->old_price = $request->old_price;
        $banner->brand_id  = $request->brand_id;
        $banner->price     = $request->price;
        $banner->user_id   = auth()->id();
        $banner->qty       = $request->qty;

        $banner->save();

        if ($request->has('uploaded_images')) {
            $base64Images = json_decode($request->uploaded_images, true);
            foreach ($base64Images as $base64) {
                DB::table('media')->insert([
                    'name'            => $base64,         // استخدام اسم الصورة المحفوظة
                    'file_name'       => $base64,         // استخدام اسم الصورة المحفوظة
                    'model_type'      => Product::class,  // نوع النموذج
                    'model_id'        => $banner->id,     // معرف النموذج
                    'collection_name' => 'images',        // اسم المجموعة
                    'disk'            => 'public',        // نوع التخزين
                    'size'            => strlen($base64), // حجم الصورة
                ]);
            }
        }

        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $banner = Product::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        // الحصول على المنتج
        $product = Product::findOrFail($id);

        // تحديث الحقول النصية مع الترجمة
        $product->setTranslation('name', 'en', $request->name_en)
            ->setTranslation('name', 'ar', $request->name_ar)
            ->setTranslation('description', 'en', $request->description_en)
            ->setTranslation('description', 'ar', $request->description_ar);

        // تحديث الحقول العادية
        $product->old_price   = $request->old_price;
        $product->brand_id    = $request->brand_id;
        $product->category_id = $request->category_id;
        $product->user_id     = auth()->id();
        $product->price       = $request->price;
        $product->qty         = $request->qty;

        // تحديث الصورة الرئيسية إذا تم رفع صورة جديدة
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة
            $product->clearMediaCollection('images/main_image');
            // إضافة الصورة الجديدة
            $product->addMedia($request->file('image'))->toMediaCollection('images/main_image');
        }
        $product->save();

        // إضافة الصور الجديدة
        if ($request->has('uploaded_images')) {

            DB::table('media')->where('model_id', $product->id)
                ->where('collection_name', 'images')

                ->where('model_type', Product::class)->delete();

            $base64Images = json_decode($request->uploaded_images, true);
            foreach ($base64Images as $base64) {
                DB::table('media')->insert([
                    'name'            => $base64,
                    'file_name'       => $base64,
                    'model_type'      => Product::class,
                    'model_id'        => $product->id,
                    'collection_name' => 'images',
                    'disk'            => 'public',
                    'size'            => strlen($base64),
                ]);
            }
        }

        return back()->with('message', __('lang.data_updated'));
    }

    public function uploadImages(Request $request)
    {
        $uploadedImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->images as $image) {
                $path             = $image->store('images', 'public');
                $uploadedImages[] = basename($path); // إرجاع اسم الملف المحفوظ فقط
            }
        }
        return response()->json([
            'message' => 'Images uploaded successfully.',
            'paths'   => $uploadedImages, // إرجاع مسارات الصور المرفوعة
        ]);
    }

    public function deleteImage(Request $request)
    {
        $imageId = $request->id;

        $media = DB::table('media')->where('id', $imageId)->first();

        if ($media) {
            Storage::disk($media->disk)->delete($media->file_name);

            DB::table('media')->where('id', $imageId)->delete();

            return response()->json(['success' => true, 'message' => __('lang.Image deleted successfully.')]);
        }

        return response()->json(['success' => false, 'message' => __('lang.Image not found.')]);
    }

}
