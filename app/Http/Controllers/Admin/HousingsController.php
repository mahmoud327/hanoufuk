<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Housing;
use App\Models\InstituteHousing;

class HousingsController extends Controller
{
    public function index()
    {
        $housings = InstituteHousing::latest()->paginate(10);
        return view('housings.index', compact('housings'));
    }

public function store(Request $request)
{
    $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'price' => 'required|numeric',
        'duration_weeks' => 'nullable|integer',
        'features' => 'nullable',
    ]);

    // ✅ فك بيانات Tagify
    $features = [];

    if ($request->features) {
        $decoded = json_decode($request->features, true);

        $features = collect($decoded)->pluck('value')->toArray();
    }

    $housing = new InstituteHousing();

    $housing->setTranslations('title', [
        'en' => $request->title_en,
        'ar' => $request->title_ar,
    ]);

    $housing->setTranslations('description', [
        'en' => $request->description_en ?? '',
        'ar' => $request->description_ar ?? '',
    ]);

    $housing->price = $request->price;
    $housing->duration_weeks = $request->duration_weeks;
    $housing->features = $features; // 👈 array of strings
    $housing->save();

    return redirect()
        ->route('housings.index')
        ->with('success', __('lang.Housing added successfully'));
}


    public function edit(InstituteHousing $housing)
    {
        return view('housings.edit_modal', compact('housing'));
    }

public function update(Request $request, InstituteHousing $housing)
{
    $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'price' => 'required|numeric',
        'duration_weeks' => 'nullable|integer',
        'features' => 'nullable',
    ]);

    $housing->setTranslations('title', [
        'en' => $request->title_en,
        'ar' => $request->title_ar,
    ]);

    $housing->setTranslations('description', [
        'en' => $request->description_en ?? '',
        'ar' => $request->description_ar ?? '',
    ]);

    // ✅ معالجة Tagify
    $features = [];

    if ($request->features) {
        $decoded = json_decode($request->features, true);

        $features = collect($decoded)->pluck('value')->toArray();
    }

    $housing->price = $request->price;
    $housing->duration_weeks = $request->duration_weeks;
    $housing->features = $features; // 👈 array of strings
    $housing->save();

    return redirect()
        ->route('housings.index')
        ->with('success', __('lang.Housing updated successfully'));
}

    public function destroy(InstituteHousing $housing)
    {
        $housing->delete();
        return redirect()->route('housings.index')->with('success', __('lang.Housing deleted successfully'));
    }
}
