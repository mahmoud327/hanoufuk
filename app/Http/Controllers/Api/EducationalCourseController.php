<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EducationalCourseResource;
use App\Models\EducationalCourse;
use Illuminate\Http\Request;

class EducationalCourseController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->integer('per_page', 10);

        $courses = EducationalCourse::latest()->paginate($perPage);

        return responseSuccess([
            'data' => EducationalCourseResource::collection($courses->items()),
            'meta' => [
                'current_page' => $courses->currentPage(),
                'last_page'    => $courses->lastPage(),
                'per_page'     => $courses->perPage(),
                'total'        => $courses->total(),
            ],
        ]);
    }
}

