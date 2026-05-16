<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $admins = User::latest()->paginate(10);
        $roles=Role::latest()->get();
        return view('users.index', compact('admins','roles'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|min:6', // Ensure password confirmation
        ]);
        $request['type']=0;

        $admin = User::create($request->all());

        return back()->with('message', __('lang.data_saved'));
    }

        public function getProfile()
    {
        return view('profile');
    }
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $data = $request->except('password'); // لا تحدث الباسورد هنا مبدئيًا

        // حدّث باقي البيانات
        $user->update($data);

        // لو المستخدم أرسل كلمة مرور جديدة، حدثها يدوياً لتفعيل setPasswordAttribute
        if ($request->filled('password')) {
            $user->password = $request->password; // هذا يُفعّل setPasswordAttribute
            $user->save();
        }

        if ($request->hasFile('image')) {
            auth()->user()->salon->clearMediaCollection('salons/main_image');
            auth()->user()->salon->addMedia($request->file('image'))->toMediaCollection('salons/main_image');
        }
        if ($request->has('uploaded_images')) {
                DB::table('media')
                    ->where('model_type', Salon::class)
                    ->where('model_id', auth()->user()->salon_id)
                    ->where('collection_name', 'salons')
                    ->delete();

            $base64Images = json_decode($request->uploaded_images, true);
            foreach ($base64Images as $base64) {
                DB::table('media')->insert([
                    'name'            => $base64,                  // Use the saved image name
                    'file_name'       => $base64,                  // Use the saved image name
                    'model_type'      => Salon::class,             // Model type
                    'model_id'        => auth()->user()->salon_id, // Model ID
                    'collection_name' => 'salons',                 // Collection name
                    'disk'            => 'public',                 // Storage type
                    'size'            => strlen($base64),          // Size of the image
                ]);
            }
        }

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
        $salon= User::find($id);
        $salon->is_active = !$salon->is_active; // Toggle the active status
        $salon->save();

        return redirect()->route('users.index')->with('success', 'user status updated successfully.');
    }

}
