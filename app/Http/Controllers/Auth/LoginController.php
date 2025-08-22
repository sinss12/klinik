<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Ambil kredensial
        $credentials = $request->only('email', 'password');

        // Coba login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Ambil user yang login
            $user = Auth::user();

            // Cek role dan arahkan
            if ($user->role === 'super_admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'admin_doctor') {
                return redirect()->route('admin_doctor.reservations.index');
            }

            // Kalau rolenya tidak dikenali, logout dan tolak akses
            Auth::logout();
            return redirect('/login')->withErrors([
                'email' => 'Akun tidak memiliki hak akses.',
            ]);
        }

        // Kalau gagal login
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    protected function authenticated($request, $user)
{
    if ($user->role === 'superadmin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'admindoctor') {
        return redirect()->route('admin_doctor.reservations');
    }

    return redirect('/'); // fallback
}

}
