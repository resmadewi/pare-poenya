<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            $this->command->error('ADMIN_PASSWORD di .env masih kosong.');
            return;
        }

        Pengguna::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama_lengkap' => 'Admin Pare Poenya',
                'password' => $password,
                'no_whatsapp' => env('ADMIN_WHATSAPP', ''),
                'email' => 'admin@pareadventure.test',
                'alamat' => 'Jl. Asparaga No. 75, Tulungrejo, Pare, Kediri',
                'peran' => 'Admin',
            ]
        );

        $this->command->info('Akun Admin siap. Username: admin');
    }
}