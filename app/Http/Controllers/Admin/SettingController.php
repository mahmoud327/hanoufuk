<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::all()->keyBy('key');
        return view('settings.edit', compact('settings'));
    }
    public function update(Request $request)
    {
        foreach ($request->settings as $key => $translations) {
            Setting::where('key', $key)->update([
                'value' => $translations,
            ]);
        }

        return back()->with('success', 'Settings updated successfully');
    }

}
