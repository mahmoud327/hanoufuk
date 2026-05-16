<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Resources\TripResource;
use App\Models\Course;
use App\Models\Trip;
use Illuminate\Http\Request;

class CourseController  extends Controller
{



   public function index(Request $request)
{
    $query = Course::whereType(0);

    // Search functionality
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;

        // Search in translatable fields (ar, en, es)
        $query->where(function($q) use ($search) {
            $q->where('title->ar', 'like', "%$search%")
              ->orWhere('title->en', 'like', "%$search%")
              ->orWhere('title->es', 'like', "%$search%");
        });
    }

    // Pagination
    $trips = $query->paginate($request->paginate ?? 10);

    // Transform with Resource
    $trips = CourseResource::collection($trips)->response()->getData(true);

    $success['courses'] = $trips['data'];
    $success['meta']    = $trips['meta'];

    return responseSuccess($success);
}

    
    public function shortCourses(Request $request)
    {
        $trips = Course::whereType(1)->paginate($request->paginate);

        $trips            = CourseResource::collection($trips)->response()->getData(true);
        $success['courses'] = $trips['data'];
        $success['meta']          = $trips['meta'];
        return responseSuccess($success);

    }


}
