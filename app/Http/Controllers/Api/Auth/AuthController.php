<?php

namespace App\Http\Controllers\Api\Auth;

use App\Exceptions\UnexpectedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Notifications\SendVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            $user = User::create($request->validated());

            $code = "1111";
            $user->fcm_token=$request->fcm_token;
            $user->pin_code = $code;
            $user->save();

        $token = $user->createToken('authToken')->plainTextToken;

            return responseSuccess([
                'token' => $token,
                'user'=>$user,
            ], __('lang.users.Registered'));

        } catch (UnexpectedException $ex) {
            return responseError($ex->getMessage(), 402);
        }
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // محاولة تسجيل الدخول
        if (!Auth::attempt($credentials)) {
            return responseSuccess([
                'type' => 0,
            ], 'بيانات الدخول غير صحيحة');
        }

        // جلب المستخدم
        $authUser = auth()->user();

        // إنشاء توكن
        $token = $authUser->createToken('authToken')->plainTextToken;

        // تحديث FCM Token
        $authUser->update([
            "fcm_token" => $request->fcm_token
        ]);

        return responseSuccess([
            'type' => 1,
            'token' => $token,
            'user'=>$authUser,

            'is_verify' => $authUser->is_verify,
        ], __('lang.users.login'));
    }

    public function sendOtp(Request $request)
    {
        $user = User::where('phone', $request->phone)->firstOrFail();

        $code = "1111";
        $user->pin_code = $code;
        $user->save();

        // $user->notify(new SendVerificationCode($code));

        return responseSuccess([
            'code' => $code,
        ], __('lang.users.valid code'));
    }

    public function verifyOtp(Request $request)
    {
        $user = User::where('phone', $request->phone)->firstOrFail();

        if ($request->code == $user->pin_code) {

            $user->update([
                'is_verify' => 1,
                "fcm_token" => $request->fcm_token
            ]);

            $token = $user->createToken('authToken')->plainTextToken;

            return responseSuccess([
                'token' => $token,
                'user'  => new UserResource($user),
            ], __('lang.users.valid code'));
        }

        return responseError('invalid code', 401);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return responseSuccess('', 'Logged out successfully');
    }
}