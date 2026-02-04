<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Peminjaman;

class PeminjamanPolicy
{
    public function view(User $user, Peminjaman $peminjaman): bool
    {
        return $user->id === $peminjaman->user_id || $user->isAdmin();
    }

    public function update(User $user, Peminjaman $peminjaman): bool
    {
        return $user->id === $peminjaman->user_id && $peminjaman->status === 'menunggu';
    }

    public function delete(User $user, Peminjaman $peminjaman): bool
    {
        return $user->id === $peminjaman->user_id && $peminjaman->status === 'menunggu';
    }

    public function approve(User $user, Peminjaman $peminjaman): bool
    {
        return $user->isAdmin() || $user->isPetugas();
    }
}
