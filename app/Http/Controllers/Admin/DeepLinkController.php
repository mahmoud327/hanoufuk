<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salon;

class DeepLinkController extends Controller
{
    public function openSalon(Request $request, $slug)
    {
        // فك تشفير الـ slug في حال كان مشفر من الـ URL
        $decodedSlug = urldecode($slug);

        // البحث عن الصالون باستخدام slug
        $salon = Salon::where('slug', $decodedSlug)->firstOrFail();

        // تجهيز البيانات
        $payload = [
            'id'   => $salon->id,
            'slug' => $salon->slug,
        ];

        return view('deeplink.open', compact('payload'));
    }
}
