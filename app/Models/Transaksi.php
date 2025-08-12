<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice',
        'kasir_id',
        'tanggal_transaksi',
        'total'
    ];

    protected $dates = ['tanggal_transaksi', 'deleted_at'];

    public function kasir()
    {
        return $this->belongsTo(Kasir::class);
    }

    public function detail()
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
