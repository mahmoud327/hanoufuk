<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PackageReource;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Package;
use App\Models\Partner;
use Illuminate\Http\Request;

class PackageController extends Controller
{

    public function index()
    {
            $packages = Package::with('features')->get();

        return responseSuccess(PackageReource::collection($packages));
    }


}
