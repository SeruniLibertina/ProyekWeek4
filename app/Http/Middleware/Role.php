<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Cek apakah user sudah login
        if (!Session::has('user')) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $user = Session::get('user');

        // Cek apakah user memiliki salah satu dari role yang diizinkan
        if (!in_array($user['role'], $roles)) {
            // Log unauthorized access attempt (optional)
            logger()->warning('Unauthorized access attempt', [
                'user_id' => $user['id'],
                'role' => $user['role'],
                'required_roles' => $roles,
                'route' => $request->route()->getName(),
                'ip' => $request->ip()
            ]);

            return $this->redirectBasedOnRole($user['role']);
        }

        return $next($request);
    }

    /**
     * Redirect user berdasarkan role mereka
     */
    private function redirectBasedOnRole(string $role): Response
    {
        $message = 'Anda tidak memiliki akses ke halaman tersebut.';

        switch ($role) {
            case 'admin':
                return redirect()->route('admin.dashboard')->with('error', $message);
            case 'student':
                return redirect()->route('student.dashboard')->with('error', $message);
            default:
                return redirect()->route('dashboard')->with('error', $message);
        }
    }
}

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Session;
// use Symfony\Component\HttpFoundation\Response;

// class Role
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
//      */
//     public function handle(Request $request, Closure $next, string ...$roles): Response
//     {
//         // Cek apakah user sudah login
//         if (!Session::has('user')) {
//             return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
//         }

//         $user = Session::get('user');

//         // Cek apakah user memiliki salah satu dari role yang diizinkan
//         if (!in_array($user['role'], $roles)) {
//             // Log unauthorized access attempt (optional)
//             logger()->warning('Unauthorized access attempt', [
//                 'user_id' => $user['id'],
//                 'role' => $user['role'],
//                 'required_roles' => $roles,
//                 'route' => $request->route()->getName(),
//                 'ip' => $request->ip()
//             ]);

//             return $this->redirectBasedOnRole($user['role']);
//         }

//         return $next($request);
//     }

//     /**
//      * Redirect user berdasarkan role mereka
//      */
//     private function redirectBasedOnRole(string $role): Response
//     {
//         $message = 'Anda tidak memiliki akses ke halaman tersebut.';
//         return redirect()->route('dashboard')->with('error', $message);
//     }
// }