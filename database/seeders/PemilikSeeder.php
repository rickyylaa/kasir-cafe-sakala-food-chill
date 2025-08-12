<?php

namespace Database\Seeders;

use App\Models\Pemilik;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PemilikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pemilik::create([
            'user_id' => 2,
            'nama' => 'Pemilik',
            'no_hp' => 8123456789013,
            'jenis_kelamin' => 'perempuan',
            'foto' => 'avatars/avatar-02.png'
        ]);
    }
}
