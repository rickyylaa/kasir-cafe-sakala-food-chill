<?php

namespace App\Http\Requests\Kategori;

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
            'tambah_nama' => ['required', 'string', 'max:100'],
            'tambah_parent_id' => ['nullable', 'exists:kategoris,id']
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_nama' => 'Nama',
            'tambah_parent_id' => 'Parent'
        ];
    }
}
