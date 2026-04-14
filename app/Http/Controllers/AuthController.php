<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (auth()->attempt($request->only('email', 'password'))) {
            return redirect('/dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function logout(Request $request)
{
    Auth::logout(); // keluarin user

    $request->session()->invalidate(); // hapus session
    $request->session()->regenerateToken();

    return redirect('/login');
}
}