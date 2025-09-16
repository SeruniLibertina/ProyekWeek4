<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LoginCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        // Cek apakah user sudah login
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $user = Session::get('user');

        // Jika ada parameter role, cek apakah user memiliki role yang sesuai
        if ($role && $user['role'] !== $role) {
            // Redirect berdasarkan role user
            return $this->redirectBasedOnRole($user['role']);
        }

        return $next($request);
    }

    /**
     * Redirect user berdasarkan role mereka
     */
    private function redirectBasedOnRole(string $role): Response
    {
        switch ($role) {
            case 'admin':
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            case 'student':
                return redirect()->route('student.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            default:
                return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }
}

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Session;
// use Symfony\Component\HttpFoundation\Response;

// class LoginCheck
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
//      */
//     public function handle(Request $request, Closure $next, ?string $role = null): Response
//     {
//         // Cek apakah user sudah login
//         if (!Session::has('user')) {
//             return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
//         }

//         $user = Session::get('user');

//         // Jika ada parameter role, cek apakah user memiliki role yang sesuai
//         if ($role && $user['role'] !== $role) {
//             // Redirect berdasarkan role user
//             return $this->redirectBasedOnRole($user['role']);
//         }

//         return $next($request);
//     }

//     /**
//      * Redirect user berdasarkan role mereka
//      */
//     private function redirectBasedOnRole(string $role): Response
//     {
//         return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
//     }
// }