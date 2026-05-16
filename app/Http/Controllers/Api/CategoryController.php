<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\FeatureReource;
use App\Models\Category;
use App\Models\Feature;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index()
    {
        return responseSuccess( CategoryResource::collection(Category::latest()->get()));
    }


       public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|array',
            'title.en' => 'required|string|max:255',
            'title.ar' => 'nullable|string|max:255',

            'image' => 'required|image|max:2048',
        ]);

        $banner = Category::create([
            'title' => $request->title,
            'type' => $request->type,
        ]);

        if ($request->hasFile('image')) {
            $banner->addMediaFromRequest('image')->toMediaCollection('categories');
        }
        refreshPublicStorage();

        return response()->json([
            'success' => true,
            'data' => new CategoryResource($banner),
        ]);
    }
    }



