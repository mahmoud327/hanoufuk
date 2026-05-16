<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\ContactUs;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactUsController extends Controller
{

    public function store(Request $request)
    {
       ContactUs::create($request->all());
       return responseSuccess([],'data saves sucefully');
    }
public function getSetting(Request $request)
{


    $lang = $request->header('lang', 'ar'); // default ar
    $key  = $request->query('key'); // ?key=about_us

    // لو فيه key رجع قيمة واحدة فقط
    if ($key) {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return responseError("Setting not found", 404);
        }

        return responseSuccess(
            [
                $key => $setting->getTranslation('value', $lang)
            ],
            'Setting loaded successfully'
        );
    }

    // لو ما فيه key رجع كل الإعدادات
    $settings = Setting::all()->mapWithKeys(function ($item) use ($lang) {
        return [
            $item->key => $item->getTranslation('value', $lang)
        ];
    });

    return responseSuccess(
        $settings,
        'Settings loaded successfully'
    );
}



}
