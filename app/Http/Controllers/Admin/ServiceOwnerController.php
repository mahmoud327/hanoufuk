<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceOwnerController extends Controller
{
    public function index()
    {
        $admins = User::where('type', 0)
            ->where('brand_name', '!=', null)
            ->latest()
            ->get();
        $brands = Brand::latest()->get();
        return view('service-owners.index', compact('admins', 'brands'));
    }
    public function store(Request $request)
    {
        $user = User::find($request->user_id);
        $user->brand_id=$request->brand_id;
        $user->save();
        return back()->with('message', __('lang.data_saved'));
    }
    public function destroy($id)
    {
        $admin = User::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);
        $admin->update($request->all());
        return back()->with('message', __('lang.data_saved'));
    }

    public function toggleActive($id)
    {
        $salon            = User::find($id);
        $salon->is_active = ! $salon->is_active; // Toggle the active status
        $salon->save();

        return redirect()->route('users.index')->with('success', 'user status updated successfully.');
    }

}
