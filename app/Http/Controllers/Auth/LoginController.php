<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            if ($request->session()->has('url.intended')) {
                return redirect()->intended('/');
            }

            return redirect('/');
        }
        else{
            return redirect()->back()->withErrors([
                'email' => 'Invalid credentials. Please try again.',
            ]);
        }

        return back()->withErrors(['email' => 'Invalid login credentials']);
    }
}
