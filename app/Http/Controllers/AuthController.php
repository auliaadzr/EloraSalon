<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan form login. Jika sudah login, langsung ke dashboard sesuai role.
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRoute(Auth::user()->role));
        }

        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Cegah session fixation
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRoute(Auth::user()->role));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }

    // Menentukan route dashboard berdasarkan role
    private function dashboardRoute(string $role): string
    {
        return $role === 'admin' ? 'admin.dashboard' : 'employee.dashboard';
    }
}