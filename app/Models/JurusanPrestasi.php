<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurusanPrestasi extends Model
{
    protected $connection = 'mysql_prestasi';
    protected $table = 'jurusan_prestasi';

    protected $fillable = [
        'siswa_id',
        'jurusan_1',
        'jurusan_2',
        'prestasi',
        'bukti_prestasi'
    ];

    // Many to One
    // Data jurusan dimiliki oleh satu siswa prestasi.
    public function siswaPrestasi()
    {
        return $this->belongsTo(SiswaPrestasi::class, 'siswa_id');
    }
}