<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysql_prestasi')->create('siswa_prestasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nisn');
            $table->string('nik');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('agama');
            $table->text('alamat');
            $table->string('hp')->nullable(); // Menyesuaikan controller yg menggunakan 'hp'
            $table->string('email');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('mysql_prestasi')->dropIfExists('siswa_prestasi');
    }
};