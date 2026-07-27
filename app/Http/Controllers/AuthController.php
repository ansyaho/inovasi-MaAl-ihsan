<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
     public function login()
    {
        return view('auth.login');
    }

    public function akses()
    {
        return view('auth.akses');
    }


    public function proseslogin(Request $request)
    {
        $login = $request->input('login');
        $password = $request->input('password');

        // 1. Coba login Siswa
        if (Auth::guard('siswa')->attempt(['username' => $login, 'password' => $password])) {
            return redirect()->route('siswa.dashboard');
        }

        // 2. Coba login Guru (Tambahan Nanti)
        if (Auth::guard('guru')->attempt(['username' => $login, 'password' => $password])) {
            return redirect()->route('guru.dashboard');
        }

        // 3. Coba login Admin/Web
        if (Auth::guard('web')->attempt(['email' => $login, 'password' => $password])) {
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Login gagal! Periksa kembali data anda.');
    }

    public function logout(Request $request)
    {
        // Logout admin (guard web)
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        // Logout siswa (guard siswa)
        if (Auth::guard('siswa')->check()) {
            Auth::guard('siswa')->logout();
        }

        if (Auth::guard('guru')->check()) {
            Auth::guard('guru')->logout();
        }

        // Bersihkan session & token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('asal');
    }

    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // Proses pengiriman email reset password
    public function sendResetLinkEmail(Request $request)
    {
        // 1. Validasi format email yang masuk
        $request->validate([
            'email' => 'required|email'
        ]);

        $email = $request->email;

        /**
         * 2. CEK APAKAH EMAIL TERDAFTAR DI TABEL ADMINS
         * Karena Guru & Siswa tidak punya email, kita hanya perlu memastikan 
         * apakah email ini milik Admin. Jika tidak ada, otomatis ditolak.
         */
        $isAdmin = DB::table('users')->where('email', $email)->exists();

        if (!$isAdmin) {
            // Berikan pesan edukatif agar Guru/Siswa tahu mereka harus lewat Admin
            return redirect()->back()->with('error', 'Email tidak dikenali sebagai Admin. Siswa dan Guru harap menghubungi Admin Sekolah untuk mereset password.');
        }

        /**
         * 3. PROSES KIRIM EMAIL RESET ADMIN
         * Memanfaatkan password broker khusus 'admins' yang ada di config/auth.php
         */
        $status = Password::broker('users')->sendResetLink(
            $request->only('email')
        );

        // 4. Respon sukses atau gagal dari Laravel Mailer
        return $status === Password::RESET_LINK_SENT
            ? redirect()->back()->with('status', 'Link reset password telah dikirim ke email Admin.')
            : redirect()->back()->withInput($request->only('email'))->with('error', __($status));
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    // Proses memperbarui password di database
    public function reset(Request $request)
    {
        // 1. Validasi inputan form
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed', // 'confirmed' mewajibkan ada input password_confirmation
        ]);

        // 2. Jalankan proses reset menggunakan broker 'users'
        $status = Password::broker('users')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                // Set password baru dan enkripsi otomatis
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        // 3. Jika sukses, arahkan kembali ke login dengan pesan sukses
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Password Anda berhasil diperbarui! Silakan login.')
            : redirect()->back()->withErrors(['email' => __($status)]);
    }

}
