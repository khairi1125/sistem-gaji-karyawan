<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Potongan extends Model
{
    protected $table = 'potongan';

    protected $fillable = [
        'karyawan_id',
        'gaji_id',
        'nama_potongan',
        'nominal',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function gaji()
    {
        return $this->belongsTo(Gaji::class);
    }
}