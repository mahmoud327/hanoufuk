<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\Banner;
use App\Models\City;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        $cites = State::latest()->get();
        return view('states.index', compact('cites'));
    }

    public function store(Request $request)
    {


        $banner = new State();
        $banner->setTranslation('name', 'en', $request->name_en)
        ->setTranslation('name', 'ar', $request->name_ar);
        $banner->country_id=$request->country_id;
        $banner->save();
        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $banner = State::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $banner = State::findOrFail($id);
        $banner->setTranslation('name', 'en', $request->name_en)
        ->setTranslation('name', 'ar', $request->name_ar);
                $banner->country_id=$request->country_id;

        $banner->save();
        return back()->with('message', __('lang.data_saved'));
    }

}
