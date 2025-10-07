<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
// use App\Models\User; // Pastikan model User ada dan bisa diakses

class RegisterController extends Controller
{
    /**
     * Tampilkan formulir pendaftaran aplikasi.
     * Route: GET /register (name: register)
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        // Mengarahkan ke view register yang Anda buat di resources/views/auth/register.blade.php
        return view('auth.register');
    }

    /**
     * Tangani permintaan pendaftaran untuk aplikasi.
     * Route: POST /register (name: register.submit)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Buat Pengguna Baru (Asumsi Anda punya Model User)
        /*
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        */
        
        // --- Dummy Logic untuk kelancaran navigasi ---
        // Jika Anda belum membuat Model dan database, gunakan logika dummy ini.
        
        // 3. Login User dan Redirect
        // Auth::login($user); 

        // Redirect ke dashboard setelah registrasi berhasil
        // Setelah Anda mengaktifkan migrasi/database, ubah bagian ini
        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan masuk.');
    }
}