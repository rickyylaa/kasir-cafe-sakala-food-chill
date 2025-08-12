<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kasir;
use App\Models\Produk;
use App\Models\Pemilik;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPemilik = Pemilik::count();
        $totalKasir = Kasir::count();
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();

        return view('pages.admin.dashboard', compact('totalPemilik', 'totalKasir', 'totalKategori', 'totalProduk'));
    }
}
