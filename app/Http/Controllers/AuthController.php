<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses otentikasi login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if ($user && ! $user->is_active) {
            return back()->withErrors([
                'email' => 'Akses ditolak: Akun Anda sedang dinonaktifkan oleh Administrator.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $target = $this->resolveIntendedRedirect($request, Auth::user());

            return redirect($target)
                ->with('success', 'Login berhasil! Selamat datang, ' . Auth::user()->nama . ' (' . ucfirst(Auth::user()->role) . ').');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan formulir registrasi.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran pengguna baru tanpa field NIM dan Prodi.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|string|email|max:100|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'nullable|in:peserta,admin',
        ]);

        $user = User::create([
            'nama'      => $validated['nama'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => $validated['role'] ?? 'peserta',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $target = $this->resolveIntendedRedirect($request, $user);

        return redirect($target)
            ->with('success', 'Registrasi berhasil! Akun Anda aktif sebagai ' . ucfirst($user->role) . '.');
    }

    /**
     * Logout pengguna dan hancurkan sesi.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Pastikan URL intended sesuai peran user agar tidak mental saat login.
     */
    private function resolveIntendedRedirect(Request $request, User $user): string
    {
        $intended = $request->session()->pull('url.intended');
        $default = $user->isAdmin() ? route('dashboard') : route('landing');

        if (! $intended) {
            return $default;
        }

        $path = '/' . ltrim((string) parse_url($intended, PHP_URL_PATH), '/');

        if ($user->isPeserta()) {
            $isAdminOnlyPath = preg_match('#^/(dashboard|events|speakers|ticket|peserta)(/|$)#', $path) === 1
                || (preg_match('#^/tickets(/|$)#', $path) === 1 && preg_match('#^/tickets/\d+/poster$#', $path) !== 1);

            return $isAdminOnlyPath ? $default : $intended;
        }

        if ($user->isAdmin() && preg_match('#^/(checkout|tiket-saya)(/|$)#', $path) === 1) {
            return $default;
        }

        return $intended;
    }
}
