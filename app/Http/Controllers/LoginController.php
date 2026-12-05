<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('login.index');
    }

    //Cek email & password)
    public function authenticate(Request $request)
    {
        // Validasi input form
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt otomatis mencocokkan password dengan hash di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Mencegah serangan Session Fixation
            return redirect('/dashboard');
        }

        // Jika salah email/password, balikkan ke login dengan pesan error
        return back()->with('error', 'Email atau password salah!')->onlyInput('email');
    }

    //Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
