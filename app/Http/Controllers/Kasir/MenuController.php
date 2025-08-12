<?php

namespace App\Http\Controllers\Kasir;

use App\Models\Produk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('harga', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        $menu = $query->orderBy('id', 'ASC')->paginate(10);
        $menu->appends($request->only('cari'));

        return view('pages.kasir.menu', compact('menu'));
    }
}
