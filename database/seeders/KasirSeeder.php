<?php

namespace Database\Seeders;

use App\Models\Kasir;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KasirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kasir::create([
            'user_id' => 3,
            'nama' => 'Kasir',
            'no_hp' => 8123456789012,
            'jenis_kelamin' => 'perempuan',
            'alamat' => 'Jambi',
            'foto' => 'avatars/avatar-02.png',
            'status' => 'aktif'
        ]);
    }
}
