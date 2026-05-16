<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstituteInsurance;
use Illuminate\Http\Request;
use App\Models\Insurance;

class InsurancesController extends Controller
{
    public function index()
    {
        $insurances = InstituteInsurance::latest()->paginate(10);
        return view('insurances.index', compact('insurances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $insurance = new InstituteInsurance();
        $insurance->setTranslations('title', [
            'en' => $request->title_en,
            'ar' => $request->title_ar,
        ]);
        $insurance->setTranslations('description', [
            'en' => $request->description_en ?? '',
            'ar' => $request->description_ar ?? '',
        ]);
        $insurance->price = $request->price;
        $insurance->save();

        return redirect()->route('insurances.index')->with('success', __('lang.Insurance added successfully'));
    }

    public function edit(InstituteInsurance $insurance)
    {
        return view('insurances.edit_modal', compact('insurance'));
    }

    public function update(Request $request, InstituteInsurance $insurance)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $insurance->setTranslations('title', [
            'en' => $request->title_en,
            'ar' => $request->title_ar,
        ]);
        $insurance->setTranslations('description', [
            'en' => $request->description_en ?? '',
            'ar' => $request->description_ar ?? '',
        ]);
        $insurance->price = $request->price;
        $insurance->save();

        return redirect()->route('insurances.index')->with('success', __('lang.Insurance updated successfully'));
    }

    public function destroy(InstituteInsurance $insurance)
    {
        $insurance->delete();
        return redirect()->route('insurances.index')->with('success', __('lang.Insurance deleted successfully'));
    }
}
