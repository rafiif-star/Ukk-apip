<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin')->except(['show', 'edit', 'update']);
    }

    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'no_identitas' => 'nullable|string|max:20|unique:users,no_identitas',
            'telepon' => 'nullable|string|max:15',
            'role' => 'required|in:admin,petugas,user',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_identitas' => $validated['no_identitas'],
            'telepon' => $validated['telepon'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        \logActivity('CREATE', 'User', "Membuat user baru: {$user->name} ({$user->role})");

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        // Admin bisa edit siapa saja, user hanya bisa edit diri sendiri
        if (auth()->user()->id !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('users.show', $user)->with('error', 'Anda tidak memiliki akses untuk mengedit user lain');
        }
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Admin bisa edit siapa saja, user hanya bisa edit diri sendiri
        if (auth()->user()->id !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('users.show', $user)->with('error', 'Anda tidak memiliki akses untuk mengubah user lain');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$user->id}",
            'no_identitas' => "nullable|string|max:20|unique:users,no_identitas,{$user->id}",
            'telepon' => 'nullable|string|max:15',
        ];

        // Hanya admin yang bisa mengubah role
        if (auth()->user()->isAdmin()) {
            $rules['role'] = 'required|in:admin,petugas,user';
        }

        $validated = $request->validate($rules);

        $oldData = $user->name;
        $user->fill($validated);
        $user->save();

        $changeText = ($oldData !== $user->name) ? "nama: {$oldData} → {$user->name}" : "data profil";
        \logActivity('UPDATE', 'User', "Mengubah {$changeText} user: {$user->email}");

        return redirect()->route('users.show', $user)->with('success', 'Profil berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        // Tidak boleh menghapus diri sendiri
        if (auth()->user()->id === $user->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun sendiri');
        }

        $userName = $user->name;
        $user->delete();

        \logActivity('DELETE', 'User', "Menghapus user: {$userName}");

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
