<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke pengembalian');
        }
        $pengembalians = Pengembalian::with('peminjaman.user', 'peminjaman.alat')->paginate(10);
        return view('pengembalian.index', compact('pengembalians'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses');
        }
        $peminjamans = Peminjaman::where('status', 'disetujui')
            ->whereDoesntHave('pengembalian')
            ->with('user', 'alat')
            ->get();
        return view('pengembalian.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses');
        }
        
        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'tgl_pengembalian' => 'required|date',
            'jumlah_dikembalikan' => 'required|integer|min:1',
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|integer|min:0',
            'keterangan_denda' => 'nullable|string',
        ]);

        $peminjaman = Peminjaman::findOrFail($validated['id_peminjaman']);

        if ($validated['jumlah_dikembalikan'] > $peminjaman->jumlah) {
            return back()->withErrors(['jumlah_dikembalikan' => 'Jumlah dikembalikan tidak boleh lebih dari jumlah peminjaman']);
        }

        // Create pengembalian record first (denda will be computed server-side below)
        $pengembalian = Pengembalian::create([
            'id_peminjaman' => $validated['id_peminjaman'],
            'tgl_pengembalian' => $validated['tgl_pengembalian'],
            'jumlah_dikembalikan' => $validated['jumlah_dikembalikan'],
            'kondisi_alat' => $validated['kondisi_alat'],
            'catatan' => $validated['catatan'],
            'denda' => 0,
            'keterangan_denda' => $validated['keterangan_denda'],
            'diterima_oleh' => auth()->id(),
        ]);

        // Return stok
        $peminjaman->alat->increment('stok', $validated['jumlah_dikembalikan']);

        // Compute denda server-side to prevent manipulation from client
        $perDayRate = 5000; // Rp per hari per unit
        $denda = 0;
        $keterangan = $validated['keterangan_denda'] ?? null;
        if ($peminjaman->tgl_rencana_kembali) {
            $rencana = \Carbon\Carbon::parse($peminjaman->tgl_rencana_kembali)->startOfDay();
            $aktual = \Carbon\Carbon::parse($validated['tgl_pengembalian'])->startOfDay();
            $lateDays = max(0, $rencana->diffInDays($aktual, false));
            if ($lateDays > 0) {
                $denda = $lateDays * $perDayRate * $validated['jumlah_dikembalikan'];
                $keterangan = $keterangan ?: "Telat {$lateDays} hari x Rp {$perDayRate} x {$validated['jumlah_dikembalikan']} unit";
            }
        }

        // Update pengembalian with computed denda
        $pengembalian->update([
            'denda' => $denda,
            'keterangan_denda' => $keterangan,
        ]);

        // Update status peminjaman
        if ($validated['jumlah_dikembalikan'] == $peminjaman->jumlah) {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tgl_kembali_aktual' => $validated['tgl_pengembalian'],
            ]);
        }

        \logActivity('CREATE', 'Pengembalian', "Menerima pengembalian peminjaman ID: {$peminjaman->id_peminjaman}");

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat');
    }

    public function show(Pengembalian $pengembalian)
    {
        return view('pengembalian.show', compact('pengembalian'));
    }

    public function edit(Pengembalian $pengembalian)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses');
        }
        return view('pengembalian.edit', compact('pengembalian'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses');
        }
        
        $validated = $request->validate([
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|integer|min:0',
            'keterangan_denda' => 'nullable|string',
        ]);

        $pengembalian->update($validated);

        \logActivity('UPDATE', 'Pengembalian', "Mengubah pengembalian ID: {$pengembalian->id_pengembalian}");

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil diubah');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses');
        }
        
        $pengembalian->delete();

        \logActivity('DELETE', 'Pengembalian', "Menghapus pengembalian ID: {$pengembalian->id_pengembalian}");

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dihapus');
    }
}
