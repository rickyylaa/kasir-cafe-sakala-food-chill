<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Helper untuk generate foto produk
        $foto = json_encode(['produks/default.png']);

        // 1️⃣ Makanan - Nasi
        $nasiKategori = Kategori::where('slug', 'nasi')->first()->id;
        $nasiProduk = [
            ['Nasi Goreng Spesial', 'nasi-goreng-spesial', 15000, 'Nasi goreng dengan topping ayam, telur, dan sayuran.'],
            ['Nasi Ayam Geprek', 'nasi-ayam-geprek', 18000, 'Nasi hangat dengan ayam geprek pedas dan sambal khas.'],
            ['Nasi Uduk Komplit', 'nasi-uduk-komplit', 16000, 'Nasi uduk gurih lengkap dengan ayam goreng dan sambal.'],
            ['Nasi Kuning Ayam', 'nasi-kuning-ayam', 17000, 'Nasi kuning dengan ayam suwir dan kerupuk.'],
            ['Nasi Bakar', 'nasi-bakar', 17000, 'Nasi bakar dengan isian ayam pedas dan rempah.'],
            ['Nasi Liwet Sunda', 'nasi-liwet-sunda', 18000, 'Nasi liwet khas Sunda lengkap dengan ayam goreng dan sambal.'],
            ['Nasi Campur Bali', 'nasi-campur-bali', 19000, 'Nasi dengan lauk Bali khas dan sambal matah.'],
            ['Nasi Goreng Seafood', 'nasi-goreng-seafood', 20000, 'Nasi goreng dengan seafood segar.'],
        ];
        foreach ($nasiProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $nasiKategori, 'foto' => $foto]);
        }

        // 2️⃣ Makanan - Mie
        $mieKategori = Kategori::where('slug', 'mie')->first()->id;
        $mieProduk = [
            ['Mie Goreng Jawa', 'mie-goreng-jawa', 14000, 'Mie goreng dengan bumbu tradisional Jawa, lengkap dengan sayuran dan telur.'],
            ['Mie Kuah Pedas', 'mie-kuah-pedas', 15000, 'Mie kuah panas dengan cita rasa pedas yang menggoda.'],
            ['Mie Ayam Bakso', 'mie-ayam-bakso', 16000, 'Mie ayam dengan tambahan bakso sapi kenyal.'],
            ['Mie Tek Tek', 'mie-tek-tek', 15000, 'Mie goreng kaki lima dengan cita rasa khas.'],
            ['Mie Goreng Seafood', 'mie-goreng-seafood', 17000, 'Mie goreng dengan seafood segar dan sayuran.'],
            ['Mie Aceh', 'mie-aceh', 18000, 'Mie khas Aceh pedas dengan bumbu rempah.'],
            ['Mie Kocok Bandung', 'mie-kocok-bandung', 17000, 'Mie kuah dengan kikil sapi dan bumbu rempah.'],
            ['Mie Goreng Tek Tek Pedas', 'mie-goreng-tek-tek-pedas', 15000, 'Mie goreng kaki lima rasa pedas.'],
        ];
        foreach ($mieProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $mieKategori, 'foto' => $foto]);
        }

        // 3️⃣ Makanan - Cemilan
        $cemilanKategori = Kategori::where('slug', 'cemilan')->first()->id;
        $cemilanProduk = [
            ['Kentang Goreng', 'kentang-goreng', 10000, 'Kentang goreng krispi disajikan dengan saus.'],
            ['Tahu Crispy', 'tahu-crispy', 8000, 'Tahu goreng renyah dengan bumbu gurih.'],
            ['Tempe Mendoan', 'tempe-mendoan', 9000, 'Tempe goreng tipis renyah khas Banyumas.'],
            ['Pisang Goreng', 'pisang-goreng', 10000, 'Pisang goreng hangat cocok untuk camilan.'],
            ['Singkong Goreng', 'singkong-goreng', 9000, 'Singkong goreng empuk dan renyah.'],
            ['Bakwan Sayur', 'bakwan-sayur', 8000, 'Bakwan renyah dengan sayur-sayuran.'],
            ['Cireng Isi', 'cireng-isi', 10000, 'Cireng isi ayam suwir pedas.'],
            ['Risoles Mayo', 'risoles-mayo', 12000, 'Risoles isi mayo dan ayam.'],
        ];
        foreach ($cemilanProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $cemilanKategori, 'foto' => $foto]);
        }

        // 4️⃣ Minuman - Kopi
        $kopiKategori = Kategori::where('slug', 'kopi')->first()->id;
        $kopiProduk = [
            ['Kopi Susu Gula Aren', 'kopi-susu-gula-aren', 12000, 'Espresso dengan campuran susu segar dan gula aren.'],
            ['Espresso', 'espresso', 10000, 'Espresso hitam pekat dengan aroma kopi kuat.'],
            ['Americano', 'americano', 11000, 'Espresso dengan tambahan air panas.'],
            ['Cappuccino', 'cappuccino', 13000, 'Kopi susu dengan foam creamy.'],
            ['Latte', 'latte', 13000, 'Espresso dengan susu steamed.'],
            ['Kopi Tubruk', 'kopi-tubruk', 9000, 'Kopi hitam khas Indonesia.'],
            ['Affogato', 'affogato', 14000, 'Espresso dengan es krim vanilla.'],
            ['Vietnam Drip', 'vietnam-drip', 12000, 'Kopi Vietnam dengan rasa bold.'],
        ];
        foreach ($kopiProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $kopiKategori, 'foto' => $foto]);
        }

        // 5️⃣ Minuman - Non Kopi
        $nonKopiKategori = Kategori::where('slug', 'non-kopi')->first()->id;
        $nonKopiProduk = [
            ['Red Velvet Latte', 'red-velvet-latte', 13000, 'Minuman creamy dengan rasa red velvet yang manis.'],
            ['Coklat Panas', 'coklat-panas', 11000, 'Minuman coklat panas klasik, cocok untuk suasana dingin.'],
            ['Matcha Latte', 'matcha-latte', 13000, 'Minuman matcha hijau creamy.'],
            ['Taro Latte', 'taro-latte', 13000, 'Minuman taro ungu creamy.'],
            ['Lemon Tea', 'lemon-tea', 10000, 'Teh segar dengan perasan lemon.'],
            ['Es Teh Manis', 'es-teh-manis', 8000, 'Es teh manis dingin menyegarkan.'],
            ['Jus Jeruk', 'jus-jeruk', 9000, 'Jus jeruk segar.'],
            ['Jus Alpukat', 'jus-alpukat', 12000, 'Jus alpukat creamy.'],
        ];
        foreach ($nonKopiProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $nonKopiKategori, 'foto' => $foto]);
        }

        // 6️⃣ Dessert - Kue
        $kueKategori = Kategori::where('slug', 'kue')->first()->id;
        $kueProduk = [
            ['Cheesecake', 'cheesecake', 20000, 'Kue lembut berbahan dasar keju, manis dan gurih.'],
            ['Brownies Coklat', 'brownies-coklat', 17000, 'Brownies legit dengan rasa coklat yang pekat.'],
            ['Red Velvet Cake', 'red-velvet-cake', 18000, 'Kue dengan rasa red velvet lembut.'],
            ['Tiramisu', 'tiramisu', 20000, 'Kue kopi dengan cream keju.'],
            ['Lapis Surabaya', 'lapis-surabaya', 19000, 'Kue lapis khas Surabaya legit.'],
            ['Kue Lumpur', 'kue-lumpur', 15000, 'Kue manis lembut dengan santan.'],
            ['Puding Coklat', 'puding-coklat', 12000, 'Puding coklat dengan saus vanilla.'],
            ['Kue Cubit', 'kue-cubit', 10000, 'Kue mini dengan topping beragam.'],
        ];
        foreach ($kueProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $kueKategori, 'foto' => $foto]);
        }

        // 7️⃣ Dessert - Es Krim
        $esKrimKategori = Kategori::where('slug', 'es-krim')->first()->id;
        $esKrimProduk = [
            ['Es Krim Vanilla', 'es-krim-vanilla', 10000, 'Es krim rasa vanilla yang lembut dan menyegarkan.'],
            ['Es Krim Coklat', 'es-krim-coklat', 10000, 'Es krim coklat manis yang cocok untuk semua usia.'],
            ['Es Krim Stroberi', 'es-krim-stroberi', 10000, 'Es krim rasa stroberi segar.'],
            ['Es Krim Matcha', 'es-krim-matcha', 12000, 'Es krim rasa matcha hijau.'],
            ['Es Krim Durian', 'es-krim-durian', 15000, 'Es krim rasa durian legit.'],
            ['Es Krim Oreo', 'es-krim-oreo', 12000, 'Es krim dengan potongan oreo renyah.'],
            ['Es Krim Mangga', 'es-krim-mangga', 11000, 'Es krim rasa mangga segar.'],
            ['Es Krim Alpukat', 'es-krim-alpukat', 13000, 'Es krim rasa alpukat creamy.'],
        ];
        foreach ($esKrimProduk as [$nama, $slug, $harga, $deskripsi]) {
            Produk::create(compact('nama', 'slug', 'harga', 'deskripsi') + ['kategori_id' => $esKrimKategori, 'foto' => $foto]);
        }
    }
}
