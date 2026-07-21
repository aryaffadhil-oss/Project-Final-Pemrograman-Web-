<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $connection = 'mysql';
    protected $table = 'jurusan';

    protected $fillable = [
        'siswa_id',
        'jurusan_1',
        'jurusan_2'
    ];

    // Many to One
    // Data jurusan dimiliki oleh satu siswa.
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}