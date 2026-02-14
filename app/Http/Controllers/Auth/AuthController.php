<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // proses login
    public function login_proses(Request $request)
    {
        Session::flash('email', $request->email);

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $data = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if(Auth::attempt($data)){
            return redirect('admin')->with('success', 'Berhasil login!');
        }else{
            return redirect()->route('login')->with('failed', 'Username atau password anda salah!');
        }
    }

        // Prosess Logout 
    public function logout(Request $request)
    {
        Auth::logout(); // Menghapus autentikasi pengguna
        $request->session()->invalidate(); // Me-reset sesi
        $request->session()->regenerateToken(); // Menghasilkan token sesi yang baru

        return redirect('/login')->with('warning', 'logged out!');
    }
}
