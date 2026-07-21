<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysql_prestasi')->create('sekolah_asal_prestasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->string('nama_sekolah');
            $table->text('alamat_sekolah');
            $table->string('npsn')->nullable();
            $table->string('tahun_lulus');
            $table->timestamps();

            $table->foreign('siswa_id')->references('id')->on('siswa_prestasi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql_prestasi')->dropIfExists('sekolah_asal_prestasi');
    }
};