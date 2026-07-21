<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SekolahAsal extends Model
{
    protected $connection = 'mysql';
    protected $table = 'sekolah_asal';

    protected $fillable = [
        'siswa_id',
        'nama_sekolah',
        'alamat_sekolah',
        'tahun_lulus',
        'nilai_rata',
        'npsn'
    ];

    // Many to One
    // Data sekolah asal dimiliki oleh satu siswa.
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}