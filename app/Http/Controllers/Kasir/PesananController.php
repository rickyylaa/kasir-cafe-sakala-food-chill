<?php

namespace App\Http\Controllers\Kasir;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PesananController extends Controller
{
    public function index()
    {
        return view('pages.kasir.pesanan');
    }

    public function struk($invoice)
    {
        $transaksi = Transaksi::with(['detail.produk', 'kasir', 'pembayaran'])->where('invoice', $invoice)->firstOrFail();
        return view('pages.kasir.struk', compact('transaksi'));
    }

    public function riwayat()
    {
        $riwayat = Transaksi::with(['detail.produk', 'pembayaran'])
            ->orderBy('tanggal_transaksi', 'DESC')
            ->get();

        return view('pages.kasir.riwayat', compact('riwayat'));
    }
}
