<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    
    protected $fillable = [
        'penghuni_id',
        'kamar_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'harga_sewa',
        'status',
    ];


    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}