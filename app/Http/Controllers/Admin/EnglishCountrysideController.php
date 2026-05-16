<?php

namespace App\Http\Controllers\Admin;

use App\Models\EnglishCountryside;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EnglishCountrysideController extends Controller
{
    public function index()
    {
        $countrysides = EnglishCountryside::with('category')->latest()->paginate(10);
        $categories = Category::where('id',6)->get(); // للاختيار في الفورم
        return view('countrysides.index', compact('countrysides','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        $countryside = EnglishCountryside::create([
            'name' => [
                'en' => $request->name_en,
                'ar' => $request->name_ar,
            ],
            'category_id' => $request->category_id,
        ]);

        if ($request->hasFile('image')) {
            $countryside->addMediaFromRequest('image')->toMediaCollection('countryside_image');
            refreshPublicStorage();
        }

        return redirect()->back()->with('success', __('lang.Added successfully'));
    }

    public function update(Request $request, $id)
    {
    $englishCountryside=    EnglishCountryside::find($id);
        
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        $englishCountryside->update([
            'name' => [
                'en' => $request->name_en,
                'ar' => $request->name_ar,
            ],
            'category_id' => $request->category_id,
        ]);

        if ($request->hasFile('image')) {
            $englishCountryside->clearMediaCollection('countryside_image');
            $englishCountryside->addMediaFromRequest('image')->toMediaCollection('countryside_image');
            refreshPublicStorage();
        }

        return redirect()->back()->with('success', __('lang.Updated successfully'));
    }

    public function destroy($id)
    {
            $englishCountryside=    EnglishCountryside::find($id);

        $englishCountryside->delete();
        return redirect()->back()->with('success', __('lang.Deleted successfully'));
    }
}
