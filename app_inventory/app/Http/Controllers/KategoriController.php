<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::paginate(10);
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('kategori.index')->with('error', 'Anda tidak memiliki akses untuk membuat kategori');
        }
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('kategori.index')->with('error', 'Anda tidak memiliki akses');
        }
        
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori',
            'deskripsi' => 'nullable|string',
        ]);

        Kategori::create($validated);

        \logActivity('CREATE', 'Kategori', "Membuat kategori: {$validated['nama_kategori']}");

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dibuat');
    }

    public function edit(Kategori $kategori)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('kategori.index')->with('error', 'Anda tidak memiliki akses untuk edit kategori');
        }
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('kategori.index')->with('error', 'Anda tidak memiliki akses');
        }
        
        $validated = $request->validate([
            'nama_kategori' => "required|string|max:255|unique:kategori,nama_kategori,{$kategori->id_kategori},id_kategori",
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);

        \logActivity('UPDATE', 'Kategori', "Mengubah kategori: {$kategori->nama_kategori}");

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diubah');
    }

    public function destroy(Kategori $kategori)
    {
        if (!auth()->user()->isAdmin() && !auth()->user()->isPetugas()) {
            return redirect()->route('kategori.index')->with('error', 'Anda tidak memiliki akses untuk hapus kategori');
        }
        
        $nama = $kategori->nama_kategori;
        $kategori->delete();

        \logActivity('DELETE', 'Kategori', "Menghapus kategori: {$nama}");

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
    }

    public function show(Kategori $kategori)
    {
        return view('kategori.show', compact('kategori'));
    }
}
