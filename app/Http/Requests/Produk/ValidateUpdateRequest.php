<?php

namespace App\Http\Requests\Produk;

use App\Rules\UniqueNIP;
use App\Rules\UniqueNoHp;
use App\Rules\UniqueUsername;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ValidateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'edit_kategori_id' => ['nullable', 'exists:kategoris,id'],
            'edit_nama' => ['required', 'string', 'max:100'],
            'edit_harga' => ['required', 'numeric'],
            'edit_deskripsi' => ['required', 'string'],
            'edit_foto' => ['nullable', 'array'],
            'edit_foto.*' => ['image', 'mimes:jpg,jpeg,png', 'max:2048']
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_kategori_id' => 'Kategori',
            'edit_nama' => 'Nama',
            'edit_harga' => 'Harga',
            'edit_deskripsi' => 'Deskripsi',
            'edit_foto' => 'Foto'
        ];
    }
}
