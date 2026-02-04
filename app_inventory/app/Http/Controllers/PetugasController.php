<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\AktifitasLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PetugasController extends Controller
{
    // Dashboard Petugas
    public function dashboard()
    {
        $peminjaman_menunggu = Peminjaman::where('status', 'menunggu')->count();
        $peminjaman_disetujui = Peminjaman::where('status', 'disetujui')->count();
        $pengembalian_pending = Pengembalian::whereNull('diterima_oleh')->count();
        $total_denda_hari_ini = Pengembalian::whereDate('tgl_pengembalian', Carbon::today())->sum('denda');

        $recent_peminjamans = Peminjaman::where('status', 'menunggu')->with('user', 'alat')->orderBy('created_at', 'desc')->limit(5)->get();
        $recent_pengembalians = Pengembalian::whereNull('diterima_oleh')->with('peminjaman.user', 'peminjaman.alat')->orderBy('created_at', 'desc')->limit(5)->get();

        return view('petugas.dashboard', compact('peminjaman_menunggu', 'peminjaman_disetujui', 'pengembalian_pending', 'total_denda_hari_ini', 'recent_peminjamans', 'recent_pengembalians'));
    }

    // Persetujuan Peminjaman - List
    public function persetujuan_index(Request $request)
    {
        $filter = $request->query('filter', 'menunggu');
        $query = Peminjaman::with('user', 'alat');

        if ($filter === 'menunggu') {
            $query->where('status', 'menunggu');
        } elseif ($filter === 'disetujui') {
            $query->where('status', 'disetujui');
        } elseif ($filter === 'ditolak') {
            $query->where('status', 'ditolak');
        }

        $peminjamans = $query->orderBy('created_at', 'desc')->paginate(15)->appends(['filter' => $filter]);

        return view('petugas.persetujuan.index', compact('peminjamans', 'filter'));
    }

    // Persetujuan Peminjaman - Show Detail
    public function persetujuan_show(Peminjaman $peminjaman)
    {
        $peminjaman->load('user', 'alat', 'approver');
        return view('petugas.persetujuan.show', compact('peminjaman'));
    }

    // Approve Peminjaman
    public function persetujuan_approve(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses']);
        }

        $alat = $peminjaman->alat;
        if ($alat->stok < $peminjaman->jumlah) {
            return back()->withErrors(['stok' => 'Stok alat tidak cukup']);
        }

        $peminjaman->update([
            'status' => 'disetujui',
            'disetujui_oleh' => auth()->id(),
        ]);

        $alat->decrement('stok', $peminjaman->jumlah);

        \logActivity('APPROVE', 'Peminjaman', "Menyetujui peminjaman ID: {$peminjaman->id_peminjaman} dari {$peminjaman->user->name} - {$alat->nama_alat}");

        return redirect()->route('petugas.persetujuan.index')->with('success', 'Peminjaman berhasil disetujui');
    }

    // Reject Peminjaman
    public function persetujuan_reject(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses']);
        }

        $keterangan = $request->input('keterangan', 'Ditolak oleh petugas');

        $peminjaman->update([
            'status' => 'ditolak',
            'keterangan' => $keterangan,
        ]);

        \logActivity('REJECT', 'Peminjaman', "Menolak peminjaman ID: {$peminjaman->id_peminjaman} dari {$peminjaman->user->name}");

        return redirect()->route('petugas.persetujuan.index')->with('success', 'Peminjaman berhasil ditolak');
    }

    // Pemantauan Pengembalian - List
    public function pengembalian_index(Request $request)
    {
        $filter = $request->query('filter', 'pending');
        $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'penerima');

        if ($filter === 'pending') {
            $query->whereNull('diterima_oleh');
        } elseif ($filter === 'completed') {
            $query->whereNotNull('diterima_oleh');
        }

        $pengembalians = $query->orderBy('created_at', 'desc')->paginate(15)->appends(['filter' => $filter]);

        return view('petugas.pengembalian.index', compact('pengembalians', 'filter'));
    }

    // Pengembalian - Show Detail
    public function pengembalian_show(Pengembalian $pengembalian)
    {
        $pengembalian->load('peminjaman.user', 'peminjaman.alat', 'penerima');
        return view('petugas.pengembalian.show', compact('pengembalian'));
    }

    // Terima Pengembalian
    public function pengembalian_terima(Request $request, Pengembalian $pengembalian)
    {
        if (!is_null($pengembalian->diterima_oleh)) {
            return back()->withErrors(['status' => 'Pengembalian sudah diterima']);
        }

        $validated = $request->validate([
            'jumlah_dikembalikan' => 'required|integer|min:1',
            'kondisi_alat' => 'required|in:baik,rusak_ringan,rusak_berat',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|integer|min:0',
        ]);

        $pengembalian->update([
            'jumlah_dikembalikan' => $validated['jumlah_dikembalikan'],
            'kondisi_alat' => $validated['kondisi_alat'],
            'catatan' => $validated['catatan'],
            'denda' => $validated['denda'] ?? 0,
            'diterima_oleh' => auth()->id(),
            'tgl_pengembalian' => Carbon::now(),
        ]);

        $peminjaman = $pengembalian->peminjaman;
        $peminjaman->update(['status' => 'dikembalikan']);

        $alat = $peminjaman->alat;
        $alat->increment('stok', $validated['jumlah_dikembalikan']);

        \logActivity('RETURN_ACCEPT', 'Pengembalian', "Menerima pengembalian dari {$peminjaman->user->name} - {$alat->nama_alat} (Kondisi: {$validated['kondisi_alat']})");

        return redirect()->route('petugas.pengembalian.index')->with('success', 'Pengembalian berhasil diterima');
    }

    // Laporan Peminjaman untuk Petugas
    public function laporan_peminjaman(Request $request)
    {
        $query = Peminjaman::with('user', 'alat', 'approver');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_peminjaman', '>=', $request->input('dari_tanggal'));
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_peminjaman', '<=', $request->input('sampai_tanggal'));
        }

        $peminjamans = $query->orderBy('tgl_peminjaman', 'desc')->paginate(20);

        return view('petugas.laporan.peminjaman', compact('peminjamans'));
    }

    // Laporan Pengembalian untuk Petugas
    public function laporan_pengembalian(Request $request)
    {
        $query = Pengembalian::with('peminjaman.user', 'peminjaman.alat', 'penerima');

        if ($request->filled('kondisi')) {
            $query->where('kondisi_alat', $request->input('kondisi'));
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tgl_pengembalian', '>=', $request->input('dari_tanggal'));
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tgl_pengembalian', '<=', $request->input('sampai_tanggal'));
        }

        $pengembalians = $query->orderBy('tgl_pengembalian', 'desc')->paginate(20);
        $total_denda = $pengembalians->sum('denda');

        return view('petugas.laporan.pengembalian', compact('pengembalians', 'total_denda'));
    }

    // Laporan Statistik Harian
    public function laporan_statistik()
    {
        $today = Carbon::today();

        $peminjaman_hari_ini = Peminjaman::whereDate('created_at', $today)->count();
        $disetujui_hari_ini = Peminjaman::whereDate('created_at', $today)->where('status', 'disetujui')->count();
        $ditolak_hari_ini = Peminjaman::whereDate('created_at', $today)->where('status', 'ditolak')->count();
        $pengembalian_hari_ini = Pengembalian::whereDate('tgl_pengembalian', $today)->count();
        $denda_hari_ini = Pengembalian::whereDate('tgl_pengembalian', $today)->sum('denda');

        $peminjaman_bulanan = Peminjaman::whereMonth('created_at', $today->month)
            ->whereYear('created_at', $today->year)
            ->get()
            ->groupBy(function ($item) {
                return $item->created_at->format('d');
            })
            ->map->count();

        $pengembalian_kondisi = Pengembalian::select('kondisi_alat')->selectRaw('COUNT(*) as count')
            ->whereMonth('tgl_pengembalian', $today->month)
            ->whereYear('tgl_pengembalian', $today->year)
            ->groupBy('kondisi_alat')
            ->get();

        return view('petugas.laporan.statistik', compact('peminjaman_hari_ini', 'disetujui_hari_ini', 'ditolak_hari_ini', 'pengembalian_hari_ini', 'denda_hari_ini', 'peminjaman_bulanan', 'pengembalian_kondisi'));
    }
}
