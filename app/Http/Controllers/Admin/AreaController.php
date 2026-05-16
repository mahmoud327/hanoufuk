<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Banner;
use App\Models\City;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $cites = Area::latest()->get();
        return view('areas.index', compact('cites'));
    }

    public function store(Request $request)
    {


        $banner = new Area();
        $banner->setTranslation('name', 'en', $request->name_en)
        ->setTranslation('name', 'ar', $request->name_ar);
        $banner->city_id=$request->city_id;
        $banner->save();
        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $banner = Area::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $banner = Area::findOrFail($id);
        $banner->setTranslation('name', 'en', $request->name_en)
        ->setTranslation('name', 'ar', $request->name_ar);
                $banner->city_id=$request->city_id;

        $banner->save();
        return back()->with('message', __('lang.data_saved'));
    }

}
