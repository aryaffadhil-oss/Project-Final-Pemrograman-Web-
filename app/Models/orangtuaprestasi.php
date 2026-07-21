<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrangTuaPrestasi extends Model
{
    protected $connection = 'mysql_prestasi';
    protected $table = 'orang_tua_prestasi';

    protected $fillable = [
        'siswa_id',
        'nama_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',
        'hp_ortu'
    ];

    // Many to One
    // Data orang tua prestasi dimiliki oleh satu siswa prestasi.
    public function siswaPrestasi()
    {
        return $this->belongsTo(SiswaPrestasi::class, 'siswa_id');
    }
}