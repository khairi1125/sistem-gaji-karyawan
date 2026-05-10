<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tunjangan extends Model
{
    protected $table = 'tunjangan';

    protected $fillable = [
        'karyawan_id',
        'gaji_id',
        'nama_tunjangan',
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