<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentCrud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Take;
use Carbon\Carbon;
use App\Models\Student;

class StudentController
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

    public function enrollStudent(Request $request, $id)
    {
        $user = Session::get('user');

        // Cari data student berdasarkan user_id
        $student = Student::where('user_id', $user['id'])->first();

        // Kalau student belum ada, bikin dulu
        if (!$student) {
            $student = Student::create([
                'user_id' => $user['id'],
                'entry_year' => date('Y'),
            ]);
        }

        // Cek apakah sudah pernah ambil course ini
        $already = Take::where('student_id', $student->student_id)
            ->where('course_id', $id)
            ->exists();

        if ($already) {
            return redirect()->back()->with('error', 'Kamu sudah mengambil course ini.');
        }

        // Insert ke tabel takes
        Take::create([
            'student_id' => $student->student_id, // ✅ pakai student_id dari tabel students
            'course_id' => $id,
            'enroll_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Course berhasil diambil.');
    }



// public function enroll($courseId)
// {
//     $user = Session::get('user');

//     // Cek apakah sudah pernah ambil course ini
//     $exists = Take::where('student_id', $user['id'])
//                   ->where('course_id', $courseId)
//                   ->exists();

//     if ($exists) {
//         return redirect()->route('student.courses.list')
//                          ->with('error', 'Anda sudah mengambil mata kuliah ini.');
//     }

//     // Kalau belum, simpan
//     Take::create([
//         'student_id' => $user['id'],
//         'course_id' => $courseId,
//         'enroll_date' => Carbon::now(),
//     ]);

//     return redirect()->route('student.courses.list')
//                      ->with('success', 'Berhasil mengambil mata kuliah.');
// }
}