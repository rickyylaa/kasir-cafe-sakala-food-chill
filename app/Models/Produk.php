<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kategori_id',
        'nama',
        'slug',
        'harga',
        'deskripsi',
        'foto'
    ];

    protected $dates = ['deleted_at'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    protected $casts = [
        'foto' => 'array'
    ];

    public function getFoto()
    {
        $fotos = is_array($this->foto) ? $this->foto : json_decode($this->foto, true) ?? [];
        return !empty($fotos) ? asset('storage/' . $fotos[0]) : asset('img/default.jpg');
    }
}
