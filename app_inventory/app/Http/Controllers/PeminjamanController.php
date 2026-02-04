<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;
use Illuminate\Http\Request;
use Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // support optional status filter via ?filter=menunggu|disetujui|ditolak
        $filter = $request->query('filter');

        if (auth()->user()->isAdmin() || auth()->user()->isPetugas()) {
            $query = Peminjaman::with('user', 'alat');
        } else {
            $query = auth()->user()->peminjamans()->with('alat');
        }

        if ($filter) {
            // validate allowed statuses to avoid injection
            $allowed = ['menunggu', 'disetujui', 'ditolak'];
            if (in_array($filter, $allowed)) {
                $query->where('status', $filter);
            }
        }

        $peminjamans = $query->orderBy('created_at', 'desc')->paginate(10)->appends(['filter' => $filter]);

        return view('peminjaman.index', compact('peminjamans', 'filter'));
    }

    public function create()
    {
        $alats = Alat::where('stok', '>', 0)->with('kategori')->get();
        return view('peminjaman.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_alat' => 'required|exists:alat,id_alat',
            'jumlah' => 'required|integer|min:1',
            'tgl_peminjaman' => 'required|date',
            'tgl_rencana_kembali' => 'required|date|after:tgl_peminjaman',
            'keterangan' => 'nullable|string',
        ]);

        $alat = Alat::findOrFail($validated['id_alat']);
        
        if ($alat->stok < $validated['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak cukup']);
        }

        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'id_alat' => $validated['id_alat'],
            'jumlah' => $validated['jumlah'],
            'tgl_peminjaman' => $validated['tgl_peminjaman'],
            'tgl_rencana_kembali' => $validated['tgl_rencana_kembali'],
            'keterangan' => $validated['keterangan'],
            'status' => 'menunggu',
        ]);

        \logActivity('CREATE', 'Peminjaman', "Mengajukan peminjaman alat: {$alat->nama_alat}");

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan');
    }

    public function show(Peminjaman $peminjaman)
    {
        $this->authorize('view', $peminjaman);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $this->authorize('update', $peminjaman);
        
        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Hanya peminjaman dengan status menunggu yang bisa diedit']);
        }

        $alats = Alat::where('stok', '>', 0)->with('kategori')->get();
        return view('peminjaman.edit', compact('peminjaman', 'alats'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $this->authorize('update', $peminjaman);
        
        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Hanya peminjaman dengan status menunggu yang bisa diedit']);
        }

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'tgl_rencana_kembali' => 'required|date|after:tgl_peminjaman',
            'keterangan' => 'nullable|string',
        ]);

        $peminjaman->update($validated);

        \logActivity('UPDATE', 'Peminjaman', "Mengubah peminjaman ID: {$peminjaman->id_peminjaman}");

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diubah');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $this->authorize('delete', $peminjaman);
        
        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Hanya peminjaman dengan status menunggu yang bisa dihapus']);
        }

        $peminjaman->delete();

        \logActivity('DELETE', 'Peminjaman', "Menghapus peminjaman ID: {$peminjaman->id_peminjaman}");

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }

    // Approve Peminjaman (Admin Only)
    public function approve(Peminjaman $peminjaman)
    {
        $this->authorize('approve', $peminjaman);

        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses']);
        }

        $alat = $peminjaman->alat;
        if ($alat->stok < $peminjaman->jumlah) {
            return back()->withErrors(['stok' => 'Stok tidak cukup untuk disetujui']);
        }

        $peminjaman->update([
            'status' => 'disetujui',
            'disetujui_oleh' => auth()->id(),
        ]);

        $alat->decrement('stok', $peminjaman->jumlah);

        \logActivity('APPROVE', 'Peminjaman', "Menyetujui peminjaman ID: {$peminjaman->id_peminjaman} dari {$peminjaman->user->name}");

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil disetujui');
    }

    // Reject Peminjaman (Admin Only)
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $this->authorize('approve', $peminjaman);

        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses']);
        }

        $peminjaman->update([
            'status' => 'ditolak',
            'keterangan' => $request->input('keterangan', $peminjaman->keterangan),
        ]);

        \logActivity('REJECT', 'Peminjaman', "Menolak peminjaman ID: {$peminjaman->id_peminjaman} dari {$peminjaman->user->name}");

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditolak');
    }
}
