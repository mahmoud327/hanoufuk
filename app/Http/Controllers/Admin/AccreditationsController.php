<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accreditation;
use Illuminate\Http\Request;

class AccreditationsController extends Controller
{
    public function index()
    {
        $accreditations = Accreditation::latest()->paginate(10);
        return view('accreditations.index', compact('accreditations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
        ]);

        $accreditation = new Accreditation();
        $accreditation->setTranslations('name', [
            'en' => $request->name_en,
            'ar' => $request->name_ar,
        ]);
        $accreditation->save();

        return redirect()->route('accreditations.index')->with('success', __('lang.Accreditation added successfully'));
    }

    public function edit(Accreditation $accreditation)
    {
        return view('accreditations.edit_modal', compact('accreditation'));
    }

    public function update(Request $request, Accreditation $accreditation)
    {
        $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
        ]);

        $accreditation->setTranslations('name', [
            'en' => $request->name_en,
            'ar' => $request->name_ar,
        ]);
        $accreditation->save();

        return redirect()->route('accreditations.index')->with('success', __('lang.Accreditation updated successfully'));
    }

    public function destroy(Accreditation $accreditation)
    {
        $accreditation->delete();
        return redirect()->route('accreditations.index')->with('success', __('lang.Accreditation deleted successfully'));
    }
}
