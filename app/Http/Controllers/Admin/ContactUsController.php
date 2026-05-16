<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\TypeContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index()
    {
        $messages = ContactUs::latest()
        ->paginate(10);
        return view('contactus.index', compact('messages')); // Pass the term data to the view
    }
    public function destroy($id)
    {
        ContactUs::find($id)->delete();
        return back()->with('message',__('lang.data_saved'));
    }
}
