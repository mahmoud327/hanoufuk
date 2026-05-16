<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TripCategory;
use App\Models\TripItem;
use Illuminate\Http\Request;

class TripItemController extends Controller
{
    public function index()
    {
        $items      = TripItem::with('category')->paginate(10);
        $categories = TripCategory::get();
        return view('trip_items.index', compact('items', 'categories'));
    }

public function store(Request $request)
{
    $request->validate([
        'trip_category_id' => 'required|exists:trip_categories,id',
        'title_en'         => 'required|string|max:255',
        'title_ar'         => 'required|string|max:255',
        'description_en'   => 'nullable|string',
        'description_ar'   => 'nullable|string',
        'days_range'       => 'required|string',
        'month'            => 'nullable|string|max:50',
        'price'            => 'nullable|numeric',
        'status'           => 'nullable|boolean',
        'tagline_en'       => 'nullable|string',
        'tagline_ar'       => 'nullable|string',
    ]);

    // تقسيم القيمة المختارة إلى days_from و days_to
    if ($request->days_range == '21+') {
        $days_from = 21;
        $days_to   = 999; // رقم كبير يمثل "21+"
    } else {
        [$days_from, $days_to] = explode('-', $request->days_range);
        $days_from = (int) $days_from;
        $days_to   = (int) $days_to;
    }

    $item                   = new TripItem();
    $item->trip_category_id = $request->trip_category_id;
    $item->setTranslations('title', [
        'en' => $request->title_en,
        'ar' => $request->title_ar,
    ]);
    $item->setTranslations('description', [
        'en' => $request->description_en ?? '',
        'ar' => $request->description_ar ?? '',
    ]);
    $item->setTranslations('tagline', [
        'en' => $request->tagline_en ?? '',
        'ar' => $request->tagline_ar ?? '',
    ]);

    $item->days_from = $days_from;
    $item->days_to   = $days_to;
    $item->month     = $request->month;
    $item->price     = $request->price;
    $item->status    = $request->status ?? 1;
    $item->save();

    if ($request->hasFile('image')) {
        $item->addMediaFromRequest('image')->toMediaCollection('trip_item');
        refreshPublicStorage();
    }

    return redirect()->route('trip_items.index')->with('success', __('lang.Trip item added successfully'));
}

    public function edit($id)
    {
        $item=TripItem::find($id);
        $categories = TripCategory::get();
        return view('trip_items.edit_modal', compact('item', 'categories'));
    }

public function update(Request $request, $id)
{
    $item = TripItem::findOrFail($id); // استخدام findOrFail أفضل للتأكد من وجود العنصر

    $request->validate([
        'trip_category_id' => 'required|exists:trip_categories,id',
        'title_en'         => 'required|string|max:255',
        'title_ar'         => 'required|string|max:255',
        'description_en'   => 'nullable|string',
        'description_ar'   => 'nullable|string',
        'days_range'       => 'required|string', // تعديل هنا
        'month'            => 'nullable|string|max:50',
        'price'            => 'nullable|numeric',
        'status'           => 'nullable|boolean',
        'tagline_en'       => 'nullable|string',
        'tagline_ar'       => 'nullable|string',
    ]);

    // تقسيم القيمة المختارة إلى days_from و days_to
    if ($request->days_range == '21+') {
        $days_from = 21;
        $days_to   = 999; // رقم كبير يمثل "21+"
    } else {
        [$days_from, $days_to] = explode('-', $request->days_range);
        $days_from = (int) $days_from;
        $days_to   = (int) $days_to;
    }

    $item->trip_category_id = $request->trip_category_id;
    $item->setTranslations('title', [
        'en' => $request->title_en,
        'ar' => $request->title_ar,
    ]);
    $item->setTranslations('description', [
        'en' => $request->description_en ?? '',
        'ar' => $request->description_ar ?? '',
    ]);
    $item->setTranslations('tagline', [
        'en' => $request->tagline_en ?? '',
        'ar' => $request->tagline_ar ?? '',
    ]);

    $item->days_from = $days_from;
    $item->days_to   = $days_to;
    $item->month     = $request->month;
    $item->price     = $request->price;
    $item->status    = $request->status ?? 1;
    $item->save();

    if ($request->hasFile('image')) {
        $item->clearMediaCollection('trip_item'); // إزالة الصورة القديمة
        $item->addMediaFromRequest('image')->toMediaCollection('trip_item');
        refreshPublicStorage();
    }

    return redirect()->route('trip_items.index')->with('success', __('lang.Trip item updated successfully'));
}


    public function destroy($id)
    {
                        $item=TripItem::find($id);

        $item->delete();
        return redirect()->route('trip_items.index')->with('success', __('lang.Trip item deleted successfully'));
    }
}
