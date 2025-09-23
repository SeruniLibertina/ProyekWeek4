<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController
{
    public function showLogin()
    {
        return view('login'); // resources/views/login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            // Simpan data user ke session
            Session::put('user', [
                'id'       => $user->user_id,
                'username' => $user->username,
                'role'     => $user->role,
                'name'     => $user->full_name,
            ]);

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

public function showRegister()
{
    return view('register'); // resources/views/register.blade.php
}

public function register(Request $request)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'username' => 'required|string|unique:users|max:255',
        'password' => 'required|string|min:6',
        'role' => 'required|in:admin,student',
    ]);

    $user = User::create([
        'full_name' => $request->full_name,
        'username' => $request->username,
        'password' => bcrypt($request->password),
        'role' => $request->role,
    ]);

    Session::put('user', [
        'id'       => $user->user_id,
        'username' => $user->username,
        'role'     => $user->role,
        'name'     => $user->full_name,
    ]);

    return redirect()->route('dashboard');
}


    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
