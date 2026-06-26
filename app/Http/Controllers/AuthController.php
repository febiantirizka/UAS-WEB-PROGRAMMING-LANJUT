<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        if ($username == 'admin' && $password == '123456') {

            session([
                'login' => true,
                'user' => 'Admin'
            ]);

            return redirect('/');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        return redirect('/login')
            ->with('success', 'Registrasi berhasil');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}
