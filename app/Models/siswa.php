<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $connection = 'mysql';
    protected $table = 'siswa';

    protected $fillable = [
        'jalur_pendaftaran',
        'nama_lengkap',
        'nisn',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'kode_pos',
        'no_hp',
        'email',
        'status_kelulusan'
    ];

    // One to One
    // Satu siswa memiliki satu data orang tua.
    public function orangTua()
    {
        return $this->hasOne(OrangTua::class, 'siswa_id');
    }

    // One to One
    // Satu siswa memiliki satu data sekolah asal.
    public function sekolahAsal()
    {
        return $this->hasOne(SekolahAsal::class, 'siswa_id');
    }

    // One to One
    // Satu siswa memiliki satu data jurusan.
    public function jurusan()
    {
        return $this->hasOne(Jurusan::class, 'siswa_id');
    }
}