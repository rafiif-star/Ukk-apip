<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class MyPengembalianController extends Controller
{
    public function create(Request $request)
    {
        // show peminjaman milik user yang sudah disetujui dan belum punya pengembalian
        $peminjamans = Peminjaman::where('user_id', auth()->id())
            ->where('status', 'disetujui')
            ->whereDoesntHave('pengembalian')
            ->with('alat')
            ->get();

        $selected = $request->query('peminjaman');
        return view('pengembalian.request_create', compact('peminjamans', 'selected'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjaman,id_peminjaman',
            'tgl_pengembalian' => 'required|date',
            'jumlah_dikembalikan' => 'required|integer|min:1',
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat',
            'catatan' => 'nullable|string'
        ]);

        $peminjaman = Peminjaman::findOrFail($validated['id_peminjaman']);

        // ensure peminjam owns it and status is disetujui
        if ($peminjaman->user_id !== auth()->id() || $peminjaman->status !== 'disetujui') {
            return back()->withErrors(['id_peminjaman' => 'Peminjaman tidak valid untuk pengembalian'])->withInput();
        }

        if ($validated['jumlah_dikembalikan'] > $peminjaman->jumlah) {
            return back()->withErrors(['jumlah_dikembalikan' => 'Jumlah dikembalikan tidak boleh melebihi jumlah dipinjam'])->withInput();
        }

        // create pengembalian record as a request (diterima_oleh null, denda 0)
        $pengembalian = Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'tgl_pengembalian' => $validated['tgl_pengembalian'],
            'jumlah_dikembalikan' => $validated['jumlah_dikembalikan'],
            'kondisi_alat' => $validated['kondisi_alat'],
            'catatan' => $validated['catatan'] ?? null,
            'denda' => 0,
            'keterangan_denda' => null,
            'diterima_oleh' => null,
        ]);

        \logActivity('REQUEST_RETURN', 'Pengembalian', "User " . auth()->user()->name . " mengajukan pengembalian: Peminjaman ID {$peminjaman->id_peminjaman}");

        return redirect()->route('peminjaman.index')->with('success', 'Permintaan pengembalian berhasil dikirim. Tunggu konfirmasi petugas.');
    }
}
