<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user() ?? User::first();
        return view('profil', compact('mahasiswa'));
    }
}
