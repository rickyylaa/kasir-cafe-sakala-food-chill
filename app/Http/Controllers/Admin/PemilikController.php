<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Pemilik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Pemilik\ValidateStoreRequest;
use App\Http\Requests\Pemilik\ValidateUpdateRequest;

class PemilikController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemilik::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%");
            });
        }

        $pemilik = $query->orderBy('id', 'ASC')->paginate(10);
        $pemilik->appends($request->only('cari'));

        return view('pages.admin.pemilik', compact('pemilik'));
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
                'role' => 'pemilik',
            ]);

            Pemilik::create([
                'user_id' => $user->id,
                'nama' => $request->tambah_nama,
                'no_hp' => $request->tambah_no_hp,
                'jenis_kelamin' => $request->tambah_jenis_kelamin,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Pemilik berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit(string $id)
    {
        $pemilik = Pemilik::with(['user'])->find($id);

        if ($pemilik) {
            return response()->json($pemilik);
        }

        return response()->json(['message' => 'Pemilik tidak ditemukan'], 404);
    }

    public function update(ValidateUpdateRequest $request, Pemilik $pemilik)
    {
        try {
            DB::beginTransaction();

            $fotoPath = $pemilik->foto;
            if ($request->hasFile('edit_foto') && $request->file('edit_foto')->isValid()) {
                $defaultAvatars = [
                    'avatars/avatar-01.png',
                    'avatars/avatar-02.png'
                ];
                if ($pemilik->foto && !in_array($pemilik->foto, $defaultAvatars) && file_exists(public_path('storage/' . $pemilik->foto))) {
                    unlink(public_path('storage/' . $pemilik->foto));
                }
                $fotoPath = $request->file('edit_foto')->storeAs('pemiliks', $request->file('edit_foto')->hashName(), 'public');
            } else {
                if (in_array($pemilik->foto, ['avatars/avatar-01.png', 'avatars/avatar-02.png'])) {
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

            $pemilik->user()->update($userData);

            $pemilik->update([
                'nama' => $request->edit_nama,
                'no_hp' => $request->edit_no_hp,
                'jenis_kelamin' => $request->edit_jenis_kelamin,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Pemilik berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function destroy(Pemilik $pemilik)
    {
        try {
            DB::beginTransaction();

            $pemilik->delete();

            DB::commit();

            toastr()->success('Pemilik berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
