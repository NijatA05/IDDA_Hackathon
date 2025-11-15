<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('user_email')) {
            return redirect()->route('dashboard.business');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:1',
        ]);

        // Simple authentication - accept any email/password for demo
        session()->put('user_email', $request->email);
        session()->put('is_authenticated', true);

        // Redirect to business page after login
        return redirect()->route('dashboard.business');
    }

    public function logout(Request $request)
    {
        session()->forget('user_email');
        session()->forget('is_authenticated');

        return redirect()->route('login');
    }
}

