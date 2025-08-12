<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'transaksi_id',
        'metode_pembayaran',
        'tanggal_pembayaran',
        'jumlah_pembayaran',
        'kembalian',
        'pelanggan'
    ];

    protected $dates = ['tanggal_pembayaran', 'deleted_at'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
