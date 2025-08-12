<?php

namespace App\Rules;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueNoHp implements ValidationRule
{
    protected ?int $ignoreId;
    protected ?string $entity;

    public function __construct(?int $ignoreId = null, ?string $entity = null)
    {
        $this->ignoreId = $ignoreId;
        $this->entity = $entity;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existsInPemilik = DB::table('pemiliks')
            ->where('no_hp', $value)
            ->when($this->entity === 'pemilik' && !is_null($this->ignoreId), fn($query) => $query->where('id', '!=', $this->ignoreId))
            ->exists();

        $existsInKasir = DB::table('kasirs')
            ->where('no_hp', $value)
            ->when($this->entity === 'kasir' && !is_null($this->ignoreId), fn($query) => $query->where('id', '!=', $this->ignoreId))
            ->exists();

        if ($existsInPemilik || $existsInKasir) {
            $fail('No HP sudah digunakan.');
        }
    }
}
