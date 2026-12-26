<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
class AuthController {
    public function show() {return Inertia::render('Admin/Login');}
    public function login(Request $r) {
        $credentials = $r->validate(['email'=>'required|email','password'=>'required|string']);
        if (!Auth::attempt($credentials)) throw ValidationException::withMessages(['email'=>'E-mel atau kata laluan tidak tepat.']);
        $r->session()->regenerate();
        return redirect()->intended('/admin');
    }
    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
