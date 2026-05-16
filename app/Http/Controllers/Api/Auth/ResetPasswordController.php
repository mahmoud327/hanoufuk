<?php

namespace App\Http\Controllers\Api\Auth;

use App\Exceptions\UnexpectedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\Auth\AuthRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{



public function newPassword(Request $request)
{
    $user = User::where('phone', $request->phone)->first();

    if (! $user) {
        return responseError(' رقم التلفون غير موجود.', 404);
    }

    if ($request->code ==  $user->pin_code) {
        $user->password=$request->new_password;
        $user->save();
        return responseSuccess('', 'تم تحديث كلمة المرور بنجاح');
    }

    return responseError('رمز التحقق غير صحيح', 402);
}


    public function verifyOtpPassword(Request $request)
    {

        $user = User::where('email', $request->email)->firstorfail();
        if ($request->code ==  $user->pin_code) {
            $user->update(['is_verify' => 1, "fcm_token" => $request->fcm_token]);

            return responseSuccess([], 'vaid code');

        }
            return responseError('invalid code', 401);
    }

}
