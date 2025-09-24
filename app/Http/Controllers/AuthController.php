<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        //form validation
        $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    //proses login
    if (Auth::attempt(['email' => $request->email, 'password'=> $request->password])){
        $request->session()->regenerate();

        $user = Auth::user();

        //arahkan sesuai role
        switch ($user->role){
        case 'admin';
           return redirect()->intended('/admin/dashboard')->with('success', 'Selamat datang Admin!');
        case 'supplier';
           return redirect()->intended('/supplier/dashboard')->with('success', 'Selamat datang Supplier!');
        default; // user biasa
           return redirect()->intended('/user/dashboard')->with('success', 'Selamat datang User!'); 
    
        }
    }
        
           
    
    return back ()->winErrors([
        'email' => 'Email atau Password Salah!'
    ])->onlyInput('email');
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda Berhasil Logout');
        
        
    }


}
