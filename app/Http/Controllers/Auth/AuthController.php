<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Menampilkan form login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Menampilkan form registrasi untuk Masyarakat
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user baru (Masyarakat)
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Ambil role Masyarakat
        $role = Role::where('name', 'Masyarakat')->first();

        // Buat user baru dengan role Masyarakat
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $role->id,
        ]);

        // Login otomatis setelah registrasi
        Auth::login($user);

        return redirect()->route('masyarakat.dashboard')->with('success', 'Registrasi berhasil! Selamat datang di SAPAMAS.');
    }

    /**
     * Proses login
     */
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

        // Cek apakah user terdaftar dan password benar
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Redirect berdasarkan role
            return match($user->role->name) {
                'Masyarakat' => redirect()->route('masyarakat.dashboard')->with('success', 'Selamat datang, ' . $user->name . '!'),
                'Admin Diskominfo' => redirect()->route('admin.dashboard')->with('success', 'Selamat datang, Admin ' . $user->name . '!'),
                'Petugas' => redirect()->route('petugas.dashboard')->with('success', 'Selamat datang, ' . $user->name . '!'),
                'Kepala' => redirect()->route('kepala.dashboard')->with('success', 'Selamat datang, ' . $user->name . '!'),
                default => redirect()->route('home'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
