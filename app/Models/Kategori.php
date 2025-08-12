<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'slug',
        'parent_id'
    ];

    protected $dates = ['deleted_at'];

    public function parent()
    {
        return $this->belongsTo(Kategori::class, 'parent_id');
    }

    public function subkategori()
    {
        return $this->hasMany(Kategori::class, 'parent_id');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }
}
