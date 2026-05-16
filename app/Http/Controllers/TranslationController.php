<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\TranslationsImport;
use App\Models\Translation;
use Maatwebsite\Excel\Facades\Excel;

class TranslationController extends Controller
{
    public function showForm()
    {
        return view('translations.upload');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new TranslationsImport, $request->file('file'));
                return Translation::get();


        return back()->with('success', 'تم رفع البيانات بنجاح');
    }
}
