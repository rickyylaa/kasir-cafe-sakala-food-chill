<?php

namespace App\Http\Controllers\Kasir;

use Carbon\Carbon;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();

        $totalProduk = Produk::count();

        $totalTransaksiHariIni = Transaksi::whereDate('tanggal_transaksi', $today)->count();
        $pemasukanTransaksiHariIni = Transaksi::whereDate('tanggal_transaksi', $today)->sum('total');
        $pemasukanTransaksiBulanIni = Transaksi::whereBetween('tanggal_transaksi', [$startOfMonth, now()])->sum('total');
        $pemasukanTransaksiTahunIni = Transaksi::whereBetween('tanggal_transaksi', [$startOfYear, now()])->sum('total');

        return view('pages.kasir.dashboard', compact('totalProduk', 'totalTransaksiHariIni', 'pemasukanTransaksiHariIni', 'pemasukanTransaksiBulanIni', 'pemasukanTransaksiTahunIni'));
    }
}
