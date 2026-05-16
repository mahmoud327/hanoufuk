<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class ShortCourseController extends Controller
{
    public function index()
    {
        $courses = Course::where('type', 1)->latest()->get();
        return view('short-courses.index', compact('courses'));
    }

    public function create()
    {
        return view('short-courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|array',
            'title.ar' => 'required|string',
            'title.en' => 'nullable|string',
            'price' => 'nullable|numeric',
            'image' => 'nullable|image',
        ]);

        $data['type'] = 1;

        $course = Course::create($data);

        if ($request->hasFile('image')) {
            $course->addMediaFromRequest('image')->toMediaCollection('courses');
            refreshPublicStorage();
        }

        return redirect()
            ->route('short-courses.index')
            ->with('success', __('lang.data_added'));
    }

    public function edit(Course $short_course)
    {
        return view('short-courses.edit', ['course' => $short_course]);
    }

    public function update(Request $request, Course $short_course)
    {

        $data = $request->validate([
            'title' => 'required|array',
            'title.ar' => 'required|string',
            'title.en' => 'nullable|string',
            'price' => 'nullable|numeric',
            'image' => 'nullable|image',
        ]);

        $short_course->update($data);

        if ($request->hasFile('image')) {
            $short_course->clearMediaCollection('courses');
            $short_course->addMediaFromRequest('image')->toMediaCollection('courses');
                        refreshPublicStorage();

        }

        return redirect()
            ->route('short-courses.index')
            ->with('success', __('lang.data_updated'));
    }

    public function destroy(Course $short_course)
    {
        $short_course->delete();

        return back()->with('success', __('lang.data_deleted'));
    }
}
