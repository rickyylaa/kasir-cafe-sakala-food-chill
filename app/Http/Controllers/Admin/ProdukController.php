<?php

namespace App\Http\Controllers\Admin;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\ValidateStoreRequest;
use App\Http\Requests\Produk\ValidateUpdateRequest;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();
        $kategori = Kategori::all();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('harga', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        $produk = $query->orderBy('id', 'ASC')->paginate(10);
        $produk->appends($request->only('cari'));

        return view('pages.admin.produk', compact('produk', 'kategori'));
    }

    public function store(ValidateStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $fotoPath = ['produks/default.png'];
            if ($request->hasFile('tambah_foto')) {
                $fotoPath = [];
                foreach ($request->file('tambah_foto') as $foto) {
                    $fotoPath[] = $foto->store('produks', 'public');
                }
            }

            Produk::create([
                'kategori_id' => $request->tambah_kategori_id,
                'nama' => $request->tambah_nama,
                'slug' => Str::slug($request->tambah_nama),
                'harga' => $request->tambah_harga,
                'deskripsi' => $request->tambah_deskripsi,
                'foto' => json_encode($fotoPath)
            ]);

            DB::commit();

            toastr()->success('Produk berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit($id)
    {
        $produk = Produk::find($id);

        if ($produk) {
            return response()->json($produk);
        }

        return response()->json(['message' => 'Produk tidak ditemukan'], 404);
    }

    public function update(ValidateUpdateRequest $request, Produk $produk)
    {
        try {
            DB::beginTransaction();

            $fotoPath = is_string($produk->foto) ? json_decode($produk->foto, true) : ($produk->foto ?? ['produks/default.png']);
            if ($request->hasFile('edit_foto')) {
                foreach ($fotoPath as $foto) {
                    if ($foto !== 'produks/default.png') {
                        $fotoPathToDelete = public_path('storage/' . $foto);
                        if (file_exists($fotoPathToDelete)) {
                            unlink($fotoPathToDelete);
                        }
                    }
                }

                $fotoPath = [];
                foreach ($request->file('edit_foto') as $foto) {
                    $fotoPath[] = $foto->storeAs('produks', $foto->hashName(), 'public');
                }
            }

            $produk->update([
                'kategori_id' => $request->edit_kategori_id,
                'nama' => $request->edit_nama,
                'slug' => Str::slug($request->edit_nama),
                'harga' => $request->edit_harga,
                'deskripsi' => $request->edit_deskripsi,
                'foto' => json_encode($fotoPath)
            ]);

            DB::commit();

            toastr()->success('Produk berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function destroy(Produk $produk)
    {
        try {
            DB::beginTransaction();

            $produk->delete();

            DB::commit();

            toastr()->success('Produk berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
