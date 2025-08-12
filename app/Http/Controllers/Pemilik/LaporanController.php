<?php

namespace App\Http\Controllers\Pemilik;

use Carbon\Carbon;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start = Carbon::now()->startOfMonth()->format('Y-m-d 00:00:00');
        $end = Carbon::now()->endOfMonth()->format('Y-m-d 23:59:59');

        if ($request->filled('date')) {
            $date = explode(' - ', $request->date);
            $start = Carbon::parse($date[0])->format('Y-m-d 00:00:00');
            $end = Carbon::parse($date[1])->format('Y-m-d 23:59:59');
        }

        $laporan = Transaksi::with(['detail.produk', 'pembayaran'])
            ->whereBetween('tanggal_transaksi', [$start, $end])
            ->orderBy('tanggal_transaksi', 'DESC')
            ->get();

        return view('pages.pemilik.laporan', compact('laporan', 'start', 'end'));
    }

    public function periode($daterange)
    {
        $date = explode('+', $daterange);
        $start = Carbon::parse($date[0])->format('Y-m-d 00:00:00');
        $end = Carbon::parse($date[1])->format('Y-m-d 23:59:59');

        $laporan = Transaksi::with(['detail.produk', 'pembayaran'])
            ->whereBetween('tanggal_transaksi', [$start, $end])
            ->orderBy('tanggal_transaksi', 'DESC')
            ->get();

        $total = $laporan->sum(function ($transaksi) {
            return $transaksi->pembayaran->sum('jumlah_pembayaran');
        });

        return view('pages.pemilik.pdf', compact('laporan', 'date', 'start', 'end', 'total'));
    }
}
