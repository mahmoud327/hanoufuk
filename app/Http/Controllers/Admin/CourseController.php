<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type'); // 0 or 1

        $courses = Course::whereType(0)
            ->latest()
            ->paginate(10);

        return view('courses.index', compact('courses', 'type'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'required|array',
            'title.ar' => 'required|string',
            'title.en' => 'nullable|string',
            'price'    => 'nullable|string',
            'type'     => 'required|in:0,1',
            'image'    => 'nullable|image',
        ]);

        $course = Course::create($data);

        if ($request->hasFile('image')) {
            $course
                ->addMediaFromRequest('image')
                ->toMediaCollection('courses');
                            refreshPublicStorage();

        }

        return redirect()
            ->route('courses.index')
            ->with('success', __('lang.data_added'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'    => 'required|array',
            'title.ar' => 'required|string',
            'title.en' => 'nullable|string',
            'price'    => 'nullable|numeric',
            'image'    => 'nullable|image',
        ]);

        $course->update($data);

        if ($request->hasFile('image')) {
            $course->clearMediaCollection('courses');
            $course->addMediaFromRequest('image')->toMediaCollection('courses');
                        refreshPublicStorage();

        }

        return redirect()
            ->route('courses.index')
            ->with('success', __('lang.data_updated'));
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return back()->with('success', __('lang.data_deleted'));
    }
}
