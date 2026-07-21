<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaPrestasi extends Model
{
    protected $connection = 'mysql_prestasi';
    protected $table = 'siswa_prestasi';

    protected $fillable = [
        'nama_lengkap',
        'nisn',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'hp',
        'email',
        'status_kelulusan'
    ];

    // One to One
    // Satu siswa prestasi memiliki satu data sekolah asal.
    public function sekolahAsalPrestasi()
    {
        return $this->hasOne(SekolahAsalPrestasi::class, 'siswa_id');
    }

    // One to One
    // Satu siswa prestasi memiliki satu data jurusan.
    public function jurusanPrestasi()
    {
        return $this->hasOne(JurusanPrestasi::class, 'siswa_id');
    }
}