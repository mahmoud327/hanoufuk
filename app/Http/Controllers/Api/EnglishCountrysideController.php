<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EnglishCountrysideResource;
use App\Models\EnglishCountryside;
use Illuminate\Http\Request;

class EnglishCountrysideController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $items = EnglishCountryside::latest()->paginate($perPage);

        return responseSuccess([
            'data' => EnglishCountrysideResource::collection($items->items()),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page'    => $items->lastPage(),
                'per_page'     => $items->perPage(),
                'total'        => $items->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $item = EnglishCountryside::findOrFail($id);

        return responseSuccess(new EnglishCountrysideResource($item));
    }

    public function store(Request $request)
    {
        $item = EnglishCountryside::create($request->only(['name','description','category_id']));

        if($request->hasFile('image')){
            $item->addMedia($request->file('image'))->toMediaCollection('countryside_image');
        }

        return responseSuccess(new EnglishCountrysideResource($item));
    }
}
