<?php

namespace App\Http\Controllers;

use App\Models\AktifitasLog;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function aktifitasLog()
    {
        $logs = AktifitasLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('reports.aktifitas-log', compact('logs'));
    }

    public function peminjamanReport(Request $request)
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

        return view('reports.peminjaman', compact('peminjamans'));
    }

    public function pengembalianReport(Request $request)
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

        return view('reports.pengembalian', compact('pengembalians'));
    }

    public function printPeminjamanReport(Request $request)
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

        $peminjamans = $query->orderBy('tgl_peminjaman', 'desc')->get();

        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            abort(500, 'PDF package not installed. Run `composer install` or `composer require barryvdh/laravel-dompdf`.');
        }

        $pdf = PDF::loadView('reports.peminjaman-pdf', compact('peminjamans'));
        return $pdf->download('laporan-peminjaman.pdf');
    }

    public function printPengembalianReport(Request $request)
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

        $pengembalians = $query->orderBy('tgl_pengembalian', 'desc')->get();

        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            abort(500, 'PDF package not installed. Run `composer install` or `composer require barryvdh/laravel-dompdf`.');
        }

        $pdf = PDF::loadView('reports.pengembalian-pdf', compact('pengembalians'));
        return $pdf->download('laporan-pengembalian.pdf');
    }

    public function myLoans()
    {
        $peminjamans = auth()->user()->peminjamans()->with('alat')->paginate(10);
        return view('reports.my-loans', compact('peminjamans'));
    }
}
