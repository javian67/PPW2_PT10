<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm() {
        return view('auth.login');
    }

public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user(); // ambil user yang login

        // Arahkan sesuai role
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/user/dashboard');
        }
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
}


   


    public function showRegisterForm() {
        return view('auth.register');
    }

public function register(Request $request)
{
    // Validasi input dari form register
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    // menyimpan user baru ke database
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role, 
    ]);

    // setelah registrasi, mengarahkan ke halaman login
    return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
}


    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
}
