<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::whereRelation('roles','name','super-admin')
        ->latest()->get();
        $roles=Role::latest()->get();
        return view('admins.index', compact('admins','roles'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|min:6', // Ensure password confirmation
        ]);
        $request['type']=1;
        $request['roles_name']=$request->roles;

        $admin = User::create($request->all());
        $admin->assignRole($request->input('roles_name'));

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
        $request['roles_name']=$request->roles;

        $admin->update($request->all());
        DB::table('model_has_roles')->where('model_id',$id)->delete();
        $admin->assignRole($request->roles);


        return back()->with('message', __('lang.data_saved'));
    }

}
