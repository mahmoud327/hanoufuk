<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $cites = Country::latest()->get();
        return view('countries.index', compact('cites'));
    }

    public function store(Request $request)
    {

        $banner = new Country();
        $banner->setTranslation('name', 'en', $request->name_en)
            ->setTranslation('name', 'ar', $request->name_ar);
        $banner->save();

        if ($request->hasFile('image')) {
            $banner->clearMediaCollection('countries');
            $banner->addMediaFromRequest('image')->toMediaCollection('countries');
        }

        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $banner = Country::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $banner = Country::findOrFail($id);
        $banner->setTranslation('name', 'en', $request->name_en)
            ->setTranslation('name', 'ar', $request->name_ar);
        $banner->save();

        if ($request->hasFile('image')) {
            $banner->clearMediaCollection('countries');
            $banner->addMediaFromRequest('image')->toMediaCollection('countries');
        }

        return back()->with('message', __('lang.data_saved'));
    }

}
