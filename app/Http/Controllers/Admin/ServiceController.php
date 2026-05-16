<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request,$id=null)
    {
        $items = Service::latest()->whereParentId(0)->get();
        return view('services.index', compact('items','id'));
    }
    public function store(Request $request,$id=null)
    {
        $service = new Service();
          $service->parent_id=$request->id?$request->id:0;
        $service->setTranslation('name', 'en', $request->title_en)
        ->setTranslation('name', 'ar', $request->title_ar);
        $service->save();

        if ($request->hasFile('image')) {
            $service->addMedia($request->file('image'))->toMediaCollection('services');
        }
        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $admin = Service::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {

        $service = Service::findOrFail($id);
        $service->setTranslation('name', 'en', $request->title_en)
        ->setTranslation('name', 'ar', $request->title_ar);
        $service->save();
        
        if ($request->hasFile('image')) {
            $service->clearMediaCollection('services');
            $service->addMedia($request->file('image'))->toMediaCollection('services');
        }

        return back()->with('message', __('lang.data_saved'));
    }

    public function subServices($id){
        $items = Service::latest()->where('parent_id',$id)->get();
        return view('services.index', compact('items','id'));

    }

}
