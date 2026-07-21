<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysql_prestasi')->create('orang_tua_prestasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->string('nama_ayah')->nullable(); // Menyesuaikan controller
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('penghasilan_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('penghasilan_ibu')->nullable();
            $table->string('hp_ortu')->nullable();
            $table->timestamps();

            // Relasi ke tabel siswa_prestasi
            $table->foreign('siswa_id')->references('id')->on('siswa_prestasi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql_prestasi')->dropIfExists('orang_tua_prestasi');
    }
};