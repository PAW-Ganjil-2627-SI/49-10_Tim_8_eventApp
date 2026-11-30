<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user() ?? User::first();
        $view = $user && $user->isAdmin() ? 'profil' : 'peserta.profil';

        return view($view, compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama'  => 'required|string|max:100',
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'nim'   => ['nullable', 'string', 'max:30', Rule::unique('users', 'nim')->ignore($user->id)],
            'prodi' => 'nullable|string|max:100',
        ]);

        // Hanya perbarui field profil (role & is_active tidak boleh diubah sendiri)
        $user->update([
            'nama'  => $validated['nama'],
            'email' => $validated['email'],
            'nim'   => filled($validated['nim'] ?? null) ? $validated['nim'] : null,
            'prodi' => filled($validated['prodi'] ?? null) ? $validated['prodi'] : null,
        ]);

        return redirect()->route('profil')
            ->with('success', 'Profil akun berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $request->session()->regenerate();

        return redirect()->route('profil')
            ->with('success', 'Kata sandi berhasil diperbarui!');
    }
}
