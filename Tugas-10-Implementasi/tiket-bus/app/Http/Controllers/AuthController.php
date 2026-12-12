<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // FR-18: halaman login
    public function tampilkanLogin()
    {
        return view('auth.login');
    }

    // FR-19: hanya username dan kata sandi yang benar yang boleh masuk
    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'required' => ':attribute wajib diisi.',
        ], [
            'username' => 'Username',
            'password' => 'Kata sandi',
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();

            return redirect()->intended('/booking');
        }

        // pesan tidak menyebut isian mana yang salah
        return back()
            ->withInput($request->only('username'))
            ->with('gagal_login', 'Username atau kata sandi salah');
    }

    // FR-21: logout mengakhiri sesi
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
