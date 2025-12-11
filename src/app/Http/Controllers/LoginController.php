<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login', ['isAdmin' => false]);
    }

    public function createAdmin()
    {
        return view('admin.login');
    }

    public function store(LoginRequest $request)
    {
        $credentials =
            $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/attendance');
        }

        return back()->withErrors(['login' => 'ログイン情報が登録されていません',])->onlyInput('email');
    }
}
