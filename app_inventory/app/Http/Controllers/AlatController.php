<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function dashboard()
    {
        // Redirect petugas ke dashboard mereka
        if (auth()->user()->isPetugas()) {
            return redirect()->route('petugas.dashboard');
        }

        $totalAlat = Alat::count();
        $kategoriCount = Kategori::count();
        $alats = Alat::with('kategori')->paginate(5);
        
        return view('dashboard', compact('totalAlat', 'kategoriCount', 'alats'));
    }

    public function index()
    {
        $alats = Alat::with('kategori')->paginate(10);
        return view('alat.index', compact('alats'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('alat.index')->with('error', 'Anda tidak memiliki akses untuk membuat alat');
        }
        $kategoris = Kategori::all();
        return view('alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('alat.index')->with('error', 'Anda tidak memiliki akses');
        }
        
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'no_seri' => 'nullable|string|unique:alat',
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        Alat::create($validated);

        \logActivity('CREATE', 'Alat', "Membuat alat: {$validated['nama_alat']}");

        return redirect()->route('alat.index')->with('success', 'Alat berhasil dibuat');
    }

    public function edit(Alat $alat)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('alat.index')->with('error', 'Anda tidak memiliki akses untuk edit alat');
        }
        $kategoris = Kategori::all();
        return view('alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('alat.index')->with('error', 'Anda tidak memiliki akses');
        }
        
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'no_seri' => "nullable|string|unique:alat,no_seri,{$alat->id_alat},id_alat",
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        $alat->update($validated);

        \logActivity('UPDATE', 'Alat', "Mengubah alat: {$alat->nama_alat}");

        return redirect()->route('alat.index')->with('success', 'Alat berhasil diubah');
    }

    public function destroy(Alat $alat)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('alat.index')->with('error', 'Anda tidak memiliki akses untuk hapus alat');
        }
        
        $nama = $alat->nama_alat;
        $alat->delete();

        \logActivity('DELETE', 'Alat', "Menghapus alat: {$nama}");

        return redirect()->route('alat.index')->with('success', 'Alat berhasil dihapus');
    }

    public function show(Alat $alat)
    {
        return view('alat.show', compact('alat'));
    }
}
