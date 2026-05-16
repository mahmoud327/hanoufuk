<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $items = PaymentMethod::latest()->paginate(10);
        return view('payment-methods.index', compact('items'));
    }

    public function store(Request $request)
    {
        $category = new PaymentMethod();
        $category->setTranslation('title', 'en', $request->title_en)
            ->setTranslation('title', 'ar', $request->title_ar);

        $category->save();

        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $category = PaymentMethod::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $category = PaymentMethod::findOrFail($id);
        $category->setTranslation('title', 'en', $request->title_en)
            ->setTranslation('title', 'ar', $request->title_ar);

        $category->save();

        return back()->with('message', __('lang.data_saved'));
    }

}
