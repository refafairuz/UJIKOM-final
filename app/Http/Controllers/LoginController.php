<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // LOGIN
    public function showLoginForm()
    {
        return view('login.login')->with('form', 'login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->has('remember'))) {
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])
            ->withInput()
            ->with('form', 'login');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
