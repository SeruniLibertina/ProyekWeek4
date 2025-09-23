<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:6'
        ]);

        Course::create($request->all());

        // ✅ konsisten pakai route yang ada
        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil ditambahkan');

    }

    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1|max:6'
        ]);

        $course->update($request->all());

        // ✅ konsisten pakai route yang ada
        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil diupdate');


    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil dihapus');

    }
}
