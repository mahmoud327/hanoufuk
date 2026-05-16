<?php
namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function profileInfo()
    {
        $user = Auth::user();
        return responseSuccess(new UserResource($user));
    }
 public function updateProfile(Request $request)
{
    $user = auth()->user();

    $validatedData = $request->validate([
        'fullname'      => 'required|string|max:255|unique:users,fullname,' . $user->id,
        'phone'         => 'nullable|string|max:255|unique:users,phone,' . $user->id,
        'password'      => 'nullable|string|min:6|confirmed',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    // تحديث fullname دائمًا، و phone فقط لو موجود في الطلب
    $updateData = ['fullname' => $request->fullname];

    if ($request->has('phone')) {
        $updateData['phone'] = $request->phone;
    }

    $user->update($updateData);

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
        $user->save();
    }

    if ($request->hasFile('profile_image')) {
        $user->clearMediaCollection('profile'); // مسح القديم
        $user->addMediaFromRequest('profile_image')->toMediaCollection('profile'); // حفظ الجديد
        refreshPublicStorage(); // عمل Copy بعد الحفظ
    }

    return responseSuccess(UserResource::make($user));
}
        public function deleteAccount()
    {
        $user= auth()->user();
        $user->update(['is_active'=>1]);

        return responseSuccess([], 'User activatie updated successfully');
    }
}
