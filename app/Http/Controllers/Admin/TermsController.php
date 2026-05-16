<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Term;

class TermsController extends Controller
{
    public function showTerms()
    {
        // جلب أول سجل من قاعدة البيانات (أو أي طريقة أخرى تناسبك)
        $term = Setting::first();

        if (!$term) {
            return view('terms')->with('message', 'Terms not found');
        }

        // إرجاع البيانات إلى العرض
        return view('terms', compact('term'));
    }

     public function edit()
    {
        // جلب أول سجل من قاعدة البيانات (أو أي طريقة أخرى تناسبك)
        $term = Setting::first();

        if (!$term) {
            return view('terms')->with('message', 'Terms not found');
        }

        // إرجاع البيانات إلى العرض
        return view('terms', compact('term'));
    }
}
