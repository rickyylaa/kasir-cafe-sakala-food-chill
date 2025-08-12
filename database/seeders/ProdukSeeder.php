<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $nasiKategori = Kategori::where('slug', 'nasi')->first()->id;
        $nasiProduk = [
            ['Nasi Goreng Spesial', 'nasi-goreng-spesial', 15000, 'Nasi goreng dengan topping ayam, telur, dan sayuran.'],
            ['Nasi Ayam Geprek', 'nasi-ayam-geprek', 18000, 'Nasi hangat dengan ayam geprek pedas dan sambal khas.'],
            ['Nasi Uduk Komplit', 'nasi-uduk-komplit', 16000, 'Nasi uduk gurih lengkap dengan ayam goreng dan sambal.'],
            ['Nasi Kuning Ayam', 'nasi-kuning-ayam', 17000, 'Nasi kuning dengan ayam suwir dan kerupuk.'],
            ['Nasi Bakar', 'nasi-bakar', 17000, 'Nasi bakar dengan isian ayam pedas dan rempah.'],
            ['Nasi Goreng Seafood', 'nasi-goreng-seafood', 20000, 'Nasi goreng dengan seafood segar.'],
        ];
        foreach ($nasiProduk as [$nama, $slug, $harga, $deskripsi]) {
            $foto = json_encode(["produks/{$slug}.jpg"]);
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + [
                'kategori_id' => $nasiKategori,
                'foto' => $foto
            ]);
        }

        $mieKategori = Kategori::where('slug', 'mie')->first()->id;
        $mieProduk = [
            ['Mie Goreng Jawa', 'mie-goreng-jawa', 14000, 'Mie goreng dengan bumbu tradisional Jawa, lengkap dengan sayuran dan telur.'],
            ['Mie Kuah Pedas', 'mie-kuah-pedas', 15000, 'Mie kuah panas dengan cita rasa pedas yang menggoda.'],
            ['Mie Tek Tek', 'mie-tek-tek', 15000, 'Mie goreng kaki lima dengan cita rasa khas.'],
            ['Mie Goreng Seafood', 'mie-goreng-seafood', 17000, 'Mie goreng dengan seafood segar dan sayuran.'],
        ];
        foreach ($mieProduk as [$nama, $slug, $harga, $deskripsi]) {
            $foto = json_encode(["produks/{$slug}.jpg"]);
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + [
                'kategori_id' => $mieKategori,
                'foto' => $foto
            ]);
        }

        $cemilanKategori = Kategori::where('slug', 'cemilan')->first()->id;
        $cemilanProduk = [
            ['Kentang Goreng', 'kentang-goreng', 10000, 'Kentang goreng krispi disajikan dengan saus.'],
            ['Tahu Crispy', 'tahu-crispy', 8000, 'Tahu goreng renyah dengan bumbu gurih.'],
            ['Tempe Mendoan', 'tempe-mendoan', 9000, 'Tempe goreng tipis renyah khas Banyumas.'],
            ['Risoles Mayo', 'risoles-mayo', 12000, 'Risoles isi mayo dan ayam.'],
        ];
        foreach ($cemilanProduk as [$nama, $slug, $harga, $deskripsi]) {
            $foto = json_encode(["produks/{$slug}.jpg"]);
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + [
                'kategori_id' => $cemilanKategori,
                'foto' => $foto
            ]);
        }

        $kopiKategori = Kategori::where('slug', 'kopi')->first()->id;
        $kopiProduk = [
            ['Kopi Susu Gula Aren', 'kopi-susu-gula-aren', 12000, 'Espresso dengan campuran susu segar dan gula aren.'],
            ['Cappuccino', 'cappuccino', 13000, 'Kopi susu dengan foam creamy.'],
            ['Latte', 'latte', 13000, 'Espresso dengan susu steamed.'],
            ['Kopi Tubruk', 'kopi-tubruk', 9000, 'Kopi hitam khas Indonesia.'],
        ];
        foreach ($kopiProduk as [$nama, $slug, $harga, $deskripsi]) {
            $foto = json_encode(["produks/{$slug}.jpg"]);
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + [
                'kategori_id' => $kopiKategori,
                'foto' => $foto
            ]);
        }

        $nonKopiKategori = Kategori::where('slug', 'non-kopi')->first()->id;
        $nonKopiProduk = [
            ['Red Velvet-Latte', 'red-velvet-latte', 13000, 'Minuman creamy dengan rasa red velvet yang manis.'],
            ['Coklat Panas', 'coklat-panas', 11000, 'Minuman coklat panas klasik, cocok untuk suasana dingin.'],
            ['Matcha Latte', 'matcha-latte', 13000, 'Minuman matcha hijau creamy.'],
            ['Lemon Tea', 'lemon-tea', 10000, 'Teh segar dengan perasan lemon.'],
            ['Es Teh Manis', 'es-teh-manis', 8000, 'Es teh manis dingin menyegarkan.'],
        ];
        foreach ($nonKopiProduk as [$nama, $slug, $harga, $deskripsi]) {
            $foto = json_encode(["produks/{$slug}.jpg"]);
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + [
                'kategori_id' => $nonKopiKategori,
                'foto' => $foto
            ]);
        }

        $kueKategori = Kategori::where('slug', 'kue')->first()->id;
        $kueProduk = [
            ['Cheesecake', 'cheesecake', 20000, 'Kue lembut berbahan dasar keju, manis dan gurih.'],
            ['Brownies Coklat', 'brownies-coklat', 17000, 'Brownies legit dengan rasa coklat yang pekat.'],
            ['Red Velvet Cake', 'red-velvet-cake', 18000, 'Kue dengan rasa red velvet lembut.'],
            ['Puding Coklat', 'puding-coklat', 12000, 'Puding coklat dengan saus vanilla.'],
        ];
        foreach ($kueProduk as [$nama, $slug, $harga, $deskripsi]) {
            $foto = json_encode(["produks/{$slug}.jpg"]);
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + [
                'kategori_id' => $kueKategori,
                'foto' => $foto
            ]);
        }
    }
}
