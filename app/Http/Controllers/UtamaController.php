<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class UtamaController extends Controller
{
    public function index()
    {
        $kategori = Kategori::with(['subkategori.produk', 'produk'])->whereNull('parent_id')->get();
        return view('pages.utama.index', compact('kategori'));
    }
}
