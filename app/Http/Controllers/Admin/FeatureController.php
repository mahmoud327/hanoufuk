<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;

class FeatureController extends Controller
{
    // INDEX
    public function index()
    {
        $features = Feature::latest()->paginate(10);
        return view('features.index', compact('features'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
        ]);

        $feature = new Feature();
        $feature->setTranslations('name', [
            'en' => $request->name_en,
            'ar' => $request->name_ar,
        ]);
        $feature->save();

        return redirect()->route('features.index')->with('success', __('lang.Feature added successfully'));
    }

    // EDIT
    public function edit(Feature $feature)
    {
        return view('features.edit_modal', compact('feature'));
    }

    // UPDATE
    public function update(Request $request, Feature $feature)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
        ]);

        $feature->setTranslations('name', [
            'en' => $request->name_en,
            'ar' => $request->name_ar,
        ]);
        $feature->save();

        return redirect()->route('features.index')->with('success', __('lang.Feature updated successfully'));
    }

    // DELETE
    public function destroy(Feature $feature)
    {
        $feature->delete();
        return redirect()->route('features.index')->with('success', __('lang.Feature deleted successfully'));
    }
}
