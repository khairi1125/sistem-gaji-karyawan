<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    
    protected $fillable = [
        'user_id',
        'nik',
        'nama',
        'jabatan',
        'departemen',
        'gaji_pokok',
        'no_telp',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gaji()
    {
        return $this->hasMany(Gaji::class);
    }

    public function tunjangan()
    {
        return $this->hasMany(Tunjangan::class);
    }

    public function potongan()
    {
        return $this->hasMany(Potongan::class);
    }
}