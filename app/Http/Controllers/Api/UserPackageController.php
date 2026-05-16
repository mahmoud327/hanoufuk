<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\UserPackage;
use Illuminate\Http\Request;

class UserPackageController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:packages,id',
        ]);

        $user           = auth()->user();
        $package        = Package::findOrFail($request->package_id);
        $currentPackage = $user->package;

        if ($currentPackage && $currentPackage->expiry_date >= now()) {
            return responseError('تم الاشتراك في باقة بالفعل وما زالت سارية', 401);
        }

        // حذف الباقة القديمة لو فيه
        UserPackage::where('user_id', $user->id)->delete();

        // الاشتراك الجديد
        UserPackage::create([
            'user_id'       => $user->id,
            'package_id'    => $package->id,
            'remaining_ads' => $package->ad_limit,
            'expiry_date'   => now()->addDays(30), // أو من package->duration إذا عندك
        ]);

        return responseSuccess([], 'تم الاشتراك في الباقة بنجاح');

    }
}
