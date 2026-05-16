<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\TypeContactUs;
use Illuminate\Http\Request;

class TypeContactUsController extends Controller
{
    public function store(Request $request)
    {

        $type = new TypeContactUs();
        $type->setTranslation('title', 'en', $request->title_en)
        ->setTranslation('title', 'ar', $request->title_ar);
        $type->save();
        return back()->with('message',__('lang.data_saved'));
    }
    public function update(Request $request,$id)
    {
        $type=TypeContactUs::find($id);
        $type->setTranslation('title', 'en', $request->title_en)
        ->setTranslation('title', 'ar', $request->title_ar);
        $type->save();
        return back()->with('message',__('lang.data_saved'));
    }

    public function destroy($id)
    {
        TypeContactUs::find($id)->delete();
        return back()->with('message',__('lang.data_saved'));
    }



}
