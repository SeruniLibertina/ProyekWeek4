<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DashboardController
{
    public function index()
    {
        $user = Session::get('user');

        if (!$user) {
            return redirect()->route('login'); // kalau belum login
        }

        switch ($user['role']) {
            case 'admin':
                return redirect()->route('admin.dashboard');   // ⬅️ langsung ke admin
            case 'student':
                return redirect()->route('student.dashboard'); // ⬅️ langsung ke student
            default:
                return view('dashboard', compact('user'));
        }
    }


    public function adminDashboard()
    {
        $user = Session::get('user');
        
        // Data untuk admin dashboard
        $totalUsers = User::count();
        $totalStudents = User::where('role', 'student')->count();
        $totalCourses = Course::count();
        $totalAdmins = User::where('role', 'admin')->count();
        
        $data = [
            'user' => $user,
            'title' => 'Admin Dashboard - ' . $user['name'],
            'totalUsers' => $totalUsers,
            'totalStudents' => $totalStudents,
            'totalCourses' => $totalCourses,
            'totalAdmins' => $totalAdmins,
            'isAdmin' => true
        ];
        
        return view('users.dashboard', $data);
    }

    public function studentDashboard()
    {
        $user = Session::get('user');
        
        // Data untuk student dashboard  
        $availableCourses = Course::all();
        $coursesCount = $availableCourses->count();
        
        $data = [
            'user' => $user,
            'title' => 'Student Dashboard - ' . $user['name'],
            'availableCourses' => $availableCourses,
            'coursesCount' => $coursesCount,
            'isAdmin' => false
        ];
        
        return view('student.dashboard', $data);
    }
}

// namespace App\Http\Controllers;

// use App\Models\User;
// use App\Models\Course;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Session;

// class DashboardController
// {
//     public function index()
//     {
//         $user = Session::get('user');
        
//         if ($user['role'] == 'admin') {
//             // Data untuk admin dashboard
//             $totalUsers = User::count();
//             $totalStudents = User::where('role', 'student')->count();
//             $totalCourses = Course::count();
//             $totalAdmins = User::where('role', 'admin')->count();
            
//             $data = [
//                 'user' => $user,
//                 'title' => 'Admin Dashboard - ' . $user['name'],
//                 'totalUsers' => $totalUsers,
//                 'totalStudents' => $totalStudents,
//                 'totalCourses' => $totalCourses,
//                 'totalAdmins' => $totalAdmins,
//                 'isAdmin' => true
//             ];
            
//             return view('dashboard', $data);
            
//         } else {
//             // Data untuk student dashboard  
//             $availableCourses = Course::all();
//             $coursesCount = $availableCourses->count();
            
//             $data = [
//                 'user' => $user,
//                 'title' => 'Student Dashboard - ' . $user['name'],
//                 'availableCourses' => $availableCourses,
//                 'coursesCount' => $coursesCount,
//                 'isAdmin' => false
//             ];
            
//             return view('dashboard', $data);
//         }
//     }
// }  