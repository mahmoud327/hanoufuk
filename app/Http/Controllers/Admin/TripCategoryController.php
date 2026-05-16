<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripCategory;
use Illuminate\Http\Request;

class TripCategoryController extends Controller
{
    public function index()
    {
        $categories = TripCategory::with('trip')->paginate(10);
        $trips      = Trip::get();
        return view('trip_categories.index', compact('categories', 'trips'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
        ]);

        $category = new TripCategory();
        $category->setTranslations('name', [
            'en' => $request->title_en,
            'ar' => $request->title_ar,
        ]);
        $category->save();

        return redirect()->route('trip_categories.index')->with('success', __('lang.Category added successfully'));
    }

    public function edit($id)
    {
        $trips    = Trip::get();
        $category = TripCategory::find($id);

        return view('trip_categories.edit_modal', compact('category', 'trips'));
    }

    public function update(Request $request, $id)
    {
        $category = TripCategory::find($id);
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
        ]);

        $category->setTranslations('name', [
            'en' => $request->title_en,
            'ar' => $request->title_ar,
        ]);
        $category->save();

        return redirect()->route('trip_categories.index')->with('success', __('lang.Category updated successfully'));
    }

    public function destroy($id)
    {
        $category = TripCategory::find($id);

        $category->delete();
        return redirect()->route('trip_categories.index')->with('success', __('lang.Category deleted successfully'));
    }
}
