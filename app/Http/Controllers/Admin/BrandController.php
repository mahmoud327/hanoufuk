<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $items = Brand::latest()->get();
        return view('brands.index', compact('items'));
    }
    public function store(Request $request)
    {
        $category = new Brand();
        $category->setTranslation('title', 'en', $request->title_en)
        ->setTranslation('title', 'ar', $request->title_ar);
        if ($request->hasFile('image')) {
            $category->clearMediaCollection('categories');
            $category->addMedia($request->file('image'))->toMediaCollection('categories');
        }
        $category->save();


        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {

        $category = Brand::findOrFail($id);
        $category->setTranslation('title', 'en', $request->title_en)
        ->setTranslation('title', 'ar', $request->title_ar);

        if ($request->hasFile('image')) {
            $category->clearMediaCollection('categories');
            $category->addMedia($request->file('image'))->toMediaCollection('categories');
        }

        $category->save();

        return back()->with('message', __('lang.data_saved'));
    }

}
