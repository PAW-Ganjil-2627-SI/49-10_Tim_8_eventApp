<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesertaController extends Controller
{
    private function rules(): array
    {
        return [
            'id_tiket'          => 'required|exists:tickets,id',
            'nama_lengkap'      => 'required|string|max:100',
            'email'             => 'required|email|max:100',
            'no_hp'             => 'required|string|max:20',
            'institusi'         => 'required|string|max:100',
            'status_pembayaran' => 'nullable|in:Menunggu,Lunas,Batal',
        ];
    }

    public function index()
    {
        $user = Auth::user();

        // RBAC & ABAC: Peserta hanya melihat data miliknya, pengelola melihat semua.
        $query = Peserta::with('ticket')->latest();

        if ($user->isPeserta()) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
            });
        }

        $pesertas = $query->get();
        $tickets  = Ticket::withCount('pesertas')->get(); // untuk form tambah di halaman index

        return view('peserta.index', compact('pesertas', 'tickets'));
    }

    public function create()
    {
        $tickets = Ticket::withCount('pesertas')->get();
        return view('peserta.create', compact('tickets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $user = Auth::user();

        // Peserta tidak boleh menentukan status pembayaran sendiri.
        if ($user->isPeserta()) {
            $validated['status_pembayaran'] = 'Menunggu';
            $validated['user_id'] = $user->id;
        } else {
            $validated['status_pembayaran'] = $validated['status_pembayaran'] ?? 'Menunggu';
        }

        Peserta::create($validated);

        return redirect()->route('peserta.index')
            ->with('success', 'Pendaftaran peserta berhasil disimpan!');
    }

    public function show(Peserta $peserta)
    {
        $this->authorize('view', $peserta);
        return view('peserta.show', compact('peserta'));
    }

    public function edit(Peserta $peserta)
    {
        $this->authorize('update', $peserta);
        $tickets = Ticket::withCount('pesertas')->get();
        return view('peserta.edit', compact('peserta', 'tickets'));
    }

    public function update(Request $request, Peserta $peserta)
    {
        $this->authorize('update', $peserta);

        $validated = $request->validate($this->rules());

        // Hanya pengelola yang boleh mengubah status pembayaran.
        if (Auth::user()->isPeserta()) {
            unset($validated['status_pembayaran']);
        }

        $peserta->update($validated);

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil diperbarui!');
    }

    public function destroy(Peserta $peserta)
    {
        $this->authorize('delete', $peserta);
        $peserta->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus!');
    }
}