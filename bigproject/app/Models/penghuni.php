<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'no_hp',
        'alamat'
    ];

    public function penyewaans()
    {
        return $this->hasMany(Penyewaan::class);
    }
}