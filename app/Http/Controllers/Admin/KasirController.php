<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Kasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Kasir\ValidateStoreRequest;
use App\Http\Requests\Kasir\ValidateUpdateRequest;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $query = Kasir::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%");
            });
        }

        $kasir = $query->orderBy('id', 'ASC')->paginate(10);
        $kasir->appends($request->only('cari'));

        return view('pages.admin.kasir', compact('kasir'));
    }

    public function store(ValidateStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $jenisKelamin = $request->tambah_jenis_kelamin;
            $fotoPath = match ($jenisKelamin) {
                'laki-laki' => 'avatars/avatar-01.png',
                'perempuan' => 'avatars/avatar-02.png'
            };

            if ($request->hasFile('tambah_foto') && $request->file('tambah_foto')->isValid()) {
                $fotoPath = $request->file('tambah_foto')
                    ->storeAs('walis', $request->file('tambah_foto')->hashName(), 'public');
            }

            $username = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);
            $password = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);

            $user = User::create([
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'kasir'
            ]);

            Kasir::create([
                'user_id' => $user->id,
                'nama' => $request->tambah_nama,
                'no_hp' => $request->tambah_no_hp,
                'jenis_kelamin' => $request->tambah_jenis_kelamin,
                'alamat' => $request->tambah_alamat,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Kasir berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit(string $id)
    {
        $kasir = Kasir::with(['user'])->find($id);

        if ($kasir) {
            return response()->json($kasir);
        }

        return response()->json(['message' => 'Kasir tidak ditemukan'], 404);
    }

    public function update(ValidateUpdateRequest $request, Kasir $kasir)
    {
        try {
            DB::beginTransaction();

            $fotoPath = $kasir->foto;
            if ($request->hasFile('edit_foto') && $request->file('edit_foto')->isValid()) {
                $defaultAvatars = [
                    'avatars/avatar-01.png',
                    'avatars/avatar-02.png'
                ];
                if ($kasir->foto && !in_array($kasir->foto, $defaultAvatars) && file_exists(public_path('storage/' . $kasir->foto))) {
                    unlink(public_path('storage/' . $kasir->foto));
                }
                $fotoPath = $request->file('edit_foto')->storeAs('kasirs', $request->file('edit_foto')->hashName(), 'public');
            } else {
                if (in_array($kasir->foto, ['avatars/avatar-01.png', 'avatars/avatar-02.png'])) {
                    $jenisKelamin = $request->edit_jenis_kelamin;
                    $fotoPath = match ($jenisKelamin) {
                        'laki-laki' => 'avatars/avatar-01.png',
                        'perempuan' => 'avatars/avatar-02.png'
                    };
                }
            }

            $userData = ['username' => $request->edit_username];

            if ($request->edit_password) {
                $userData['password'] = Hash::make($request->edit_password);
            }

            $kasir->user()->update($userData);

            $kasir->update([
                'nama' => $request->edit_nama,
                'no_hp' => $request->edit_no_hp,
                'jenis_kelamin' => $request->edit_jenis_kelamin,
                'alamat' => $request->edit_alamat,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Kasir berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function destroy(Kasir $kasir)
    {
        try {
            DB::beginTransaction();

            $kasir->delete();

            DB::commit();

            toastr()->success('Kasir berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
