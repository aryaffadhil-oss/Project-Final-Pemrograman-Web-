<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrangTua extends Model
{
    protected $connection = 'mysql';
    protected $table = 'orang_tua';

    protected $fillable = [
        'siswa_id',
        'ayah_nama',
        'ayah_pekerjaan',
        'ayah_penghasilan',
        'ibu_nama',
        'ibu_pekerjaan',
        'ibu_penghasilan',
        'wali_nama',
        'wali_pekerjaan',
        'no_hp_ortu'
    ];

    // Many to One
    // Data orang tua dimiliki oleh satu siswa.
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}