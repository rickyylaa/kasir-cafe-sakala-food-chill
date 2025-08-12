<?php

namespace App\Http\Requests\Produk;

use App\Rules\UniqueNIP;
use App\Rules\UniqueNoHp;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ValidateStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tambah_kategori_id' => ['nullable', 'exists:kategoris,id'],
            'tambah_nama' => ['required', 'string', 'max:100'],
            'tambah_harga' => ['required', 'numeric'],
            'tambah_deskripsi' => ['required', 'string'],
            'tambah_foto' => ['nullable', 'array'],
            'tambah_foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:2048']
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_kategori_id' => 'Kategori',
            'tambah_nama' => 'Nama',
            'tambah_harga' => 'Harga',
            'tambah_deskripsi' => 'Deskripsi',
            'tambah_foto' => 'Foto'
        ];
    }
}
