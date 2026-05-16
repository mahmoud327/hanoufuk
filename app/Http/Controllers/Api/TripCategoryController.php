<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TripCategoryResource;
use App\Models\TripCategory;

class TripCategoryController extends Controller
{

    public function index()
    {
        $categories = TripCategory::get();
        return responseSuccess(TripCategoryResource::collection($categories));

    }

}
