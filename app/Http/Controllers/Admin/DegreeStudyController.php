<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DegreeStudy;
use Illuminate\Http\Request;

class DegreeStudyController extends Controller
{
    public function index()
    {
        $degrees = DegreeStudy::latest()->paginate(10);
        return view('degree_studies.index', compact('degrees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
        ]);

        DegreeStudy::create([
            'title' => [
                'ar' => $request->title_ar,
                'en' => $request->title_en,
            ],
        ]);

        return redirect()->route('degree-studies.index')
            ->with('success', __('lang.degree_created'));
    }

    public function update(Request $request, DegreeStudy $degreeStudy)
    {
        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
        ]);

        $degreeStudy->update([
            'title' => [
                'ar' => $request->title_ar,
                'en' => $request->title_en,
            ],
        ]);

        return redirect()->route('degree-studies.index')
            ->with('success', __('lang.degree_updated'));
    }

    public function destroy(DegreeStudy $degreeStudy)
    {
        $degreeStudy->delete();
        return redirect()->route('degree-studies.index')
            ->with('success', __('lang.degree_deleted'));
    }
}
