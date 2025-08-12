<?php

namespace App\Http\Requests\Kategori;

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
            'edit_nama' => ['required', 'string', 'max:100'],
            'edit_parent_id' => ['nullable', 'exists:kategoris,id']
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_nama' => 'Nama',
            'edit_parent_id' => 'Parent'
        ];
    }
}
