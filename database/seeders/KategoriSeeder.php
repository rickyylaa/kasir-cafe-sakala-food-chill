<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori utama

        $makanan = Kategori::create([
            'nama' => 'Makanan',
            'slug' => 'makanan',
            'parent_id' => NULL
        ]);

        $minuman = Kategori::create([
            'nama' => 'Minuman',
            'slug' => 'minuman',
            'parent_id' => NULL
        ]);

        $dessert = Kategori::create([
            'nama' => 'Dessert',
            'slug' => 'dessert',
            'parent_id' => NULL
        ]);

        // Subkategori

        Kategori::create([
            'nama' => 'Nasi',
            'slug' => 'nasi',
            'parent_id' => $makanan->id
        ]);

        Kategori::create([
            'nama' => 'Mie',
            'slug' => 'mie',
            'parent_id' => $makanan->id
        ]);

        Kategori::create([
            'nama' => 'Cemilan',
            'slug' => 'cemilan',
            'parent_id' => $makanan->id
        ]);

        Kategori::create([
            'nama' => 'Kopi',
            'slug' => 'kopi',
            'parent_id' => $minuman->id
        ]);

        Kategori::create([
            'nama' => 'Non Kopi',
            'slug' => 'non-kopi',
            'parent_id' => $minuman->id
        ]);

        Kategori::create([
            'nama' => 'Kue',
            'slug' => 'kue',
            'parent_id' => $dessert->id
        ]);

        Kategori::create([
            'nama' => 'Es Krim',
            'slug' => 'es-krim',
            'parent_id' => $dessert->id
        ]);
    }
}
