<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentCrud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentController extends Controller
{
    /**
     * Display course list for students
     */
    public function courseList()
    {
        $user = Session::get('user');
        $courses = Course::all();
        
        return view('student.course_list', [
            'user' => $user,
            'courses' => $courses,
            'title' => 'Course List - ' . $user['name']
        ]);
    }

    /**
     * Display a listing of student crud data
     */
    public function index()
    {
        $user = Session::get('user');
        $studentData = StudentCrud::where('student_id', $user['id'])->get();
        
        return view('student.student_crud.index', [
            'user' => $user,
            'studentData' => $studentData,
            'title' => 'My Data - ' . $user['name']
        ]);
    }

    /**
     * Show the form for creating a new resource
     */
    public function create()
    {
        $user = Session::get('user');
        
        return view('student.student_crud.create', [
            'user' => $user,
            'title' => 'Add New Data - ' . $user['name']
        ]);
    }

    /**
     * Store a newly created resource in storage
     */
    public function store(Request $request)
    {
        $user = Session::get('user');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        StudentCrud::create([
            'student_id' => $user['id'],
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('student.crud.index')
                        ->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource
     */
    public function edit(string $id)
    {
        $user = Session::get('user');
        $data = StudentCrud::where('id', $id)
                          ->where('student_id', $user['id'])
                          ->firstOrFail();
        
        return view('student.student_crud.edit', [
            'user' => $user,
            'data' => $data,
            'title' => 'Edit Data - ' . $user['name']
        ]);
    }

    /**
     * Update the specified resource in storage
     */
    public function update(Request $request, string $id)
    {
        $user = Session::get('user');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = StudentCrud::where('id', $id)
                          ->where('student_id', $user['id'])
                          ->firstOrFail();

        $data->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('student.crud.index')
                        ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage
     */
    public function destroy(string $id)
    {
        $user = Session::get('user');
        
        $data = StudentCrud::where('id', $id)
                          ->where('student_id', $user['id'])
                          ->firstOrFail();

        $data->delete();

        return redirect()->route('student.crud.index')
                        ->with('success', 'Data berhasil dihapus.');
    }
}