<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Tampilkan form login
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

         if (Auth::attempt($credentials)) {
            $user = Auth::user();

            /**
             * LOGIKA PENGALIHAN BERDASARKAN ROLE:
             * Memeriksa apakah user yang login adalah 'admin' atau 'dinas'.
             */
            if ($user->role === 'admin') {
                // Jika Admin, arahkan ke dashboard utama admin
                return redirect()->intended('/admin/home/dashboard');
            } 

            if ($user->role === 'dinas') {
                // Jika Dinas, arahkan ke halaman khusus dinas tersebut (menggunakan username sebagai slug)
                return redirect()->intended('/dinas/dashboard' . $user->username);
            }
        

        return back()->withErrors(['email' => 'Email atau password salah']);
         
    }
    }

    public function logout(Request $request)
{
    Auth::logout();

    // Hapus session
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect ke halaman login
    return redirect('/');
}

}
