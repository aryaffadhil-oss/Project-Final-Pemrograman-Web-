<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SekolahAsalPrestasi extends Model
{
    protected $connection = 'mysql_prestasi';
    protected $table = 'sekolah_asal_prestasi';

    protected $fillable = [
        'siswa_id',
        'nama_sekolah',
        'alamat_sekolah',
        'npsn',
        'tahun_lulus'
    ];

    // Many to One
    // Data sekolah asal dimiliki oleh satu siswa prestasi.
    public function siswaPrestasi()
    {
        return $this->belongsTo(SiswaPrestasi::class, 'siswa_id');
    }
}