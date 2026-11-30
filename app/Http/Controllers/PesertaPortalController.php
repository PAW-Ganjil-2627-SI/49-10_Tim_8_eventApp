<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesertaPortalController extends Controller
{
    /**
     * Tampilkan riwayat tiket & pendaftaran milik peserta yang sedang login.
     */
    public function index()
    {
        $user = Auth::user();

        $pesertas = Peserta::with('ticket')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere(function ($legacyQuery) use ($user) {
                        $legacyQuery->whereNull('user_id')
                            ->where('email', $user->email);
                    });
            })
            ->latest()
            ->get();

        return view('peserta.tiket-saya', compact('pesertas', 'user'));
    }

    /**
     * Tampilkan formulir pemesanan / checkout tiket untuk peserta.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $tickets = Ticket::withCount([
            'pesertas' => fn ($query) => $query->where('status_pembayaran', '!=', 'Batal'),
        ])->orderBy('harga', 'asc')->get();
        $selectedTicketId = $request->query('id_tiket');

        return view('peserta.checkout', compact('tickets', 'selectedTicketId', 'user'));
    }

    /**
     * Simpan pesanan tiket baru oleh peserta dengan pemeriksaan kuota transaksional
     * dan status awal terkunci ke Menunggu.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tiket'     => 'required|exists:tickets,id',
            'nama_lengkap' => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'no_hp'        => 'required|string|max:20',
            'institusi'    => 'required|string|max:100',
        ]);

        DB::transaction(function () use ($validated) {
            $ticket = Ticket::lockForUpdate()->findOrFail($validated['id_tiket']);
            $activeCount = $ticket->pesertas()
                ->where('status_pembayaran', '!=', 'Batal')
                ->count();

            if ($activeCount >= $ticket->kuota) {
                throw ValidationException::withMessages([
                    'id_tiket' => 'Maaf, kuota kategori tiket ini sudah habis.',
                ]);
            }

            Peserta::create([
                'user_id'           => Auth::id(),
                'id_tiket'          => $ticket->id,
                'nama_lengkap'      => $validated['nama_lengkap'],
                'email'             => $validated['email'],
                'no_hp'             => $validated['no_hp'],
                'institusi'         => $validated['institusi'],
                'status_pembayaran' => 'Menunggu',
            ]);
        });

        return redirect()->route('tiket-saya.index')
            ->with('success', 'Pesanan tiket berhasil dibuat! Status saat ini: Menunggu konfirmasi Administrator.');
    }

    /**
     * Tampilkan form edit biodata pendaftaran tiket milik peserta sendiri (Anti-IDOR).
     */
    public function edit(Peserta $peserta)
    {
        $this->authorize('update', $peserta);
        $peserta->load('ticket');

        return view('peserta.edit-biodata', compact('peserta'));
    }

    /**
     * Perbarui biodata pendaftaran tiket milik peserta tanpa mengubah status pembayaran.
     */
    public function update(Request $request, Peserta $peserta)
    {
        $this->authorize('update', $peserta);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'no_hp'        => 'required|string|max:20',
            'institusi'    => 'required|string|max:100',
        ]);

        $peserta->update($validated);

        return redirect()->route('tiket-saya.index')
            ->with('success', 'Biodata pendaftaran tiket berhasil diperbarui.');
    }
}
