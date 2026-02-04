<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class PeminjamSeeder extends Seeder
{
    public function run()
    {
        $email = 'peminjam@test.local';

        $user = User::where('email', $email)->first();

        if (! $user) {
            User::create([
                'name' => 'Peminjam Test',
                'email' => $email,
                'password' => bcrypt('password123'),
                'role' => 'peminjam',
                'email_verified_at' => now(),
            ]);

            $this->command->info('created_new');
        } else {
            $user->update([
                'password' => bcrypt('password123'),
                'role' => 'peminjam',
            ]);

            $this->command->info('exists_and_updated');
        }
    }
}
