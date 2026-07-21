<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysql')->create('orang_tua', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id'); // Relasi ke tabel siswa
            $table->string('ayah_nama')->nullable();
            $table->string('ayah_pekerjaan')->nullable();
            $table->string('ayah_penghasilan')->nullable();
            $table->string('ibu_nama')->nullable();
            $table->string('ibu_pekerjaan')->nullable();
            $table->string('ibu_penghasilan')->nullable();
            $table->string('wali_nama')->nullable();
            $table->string('wali_pekerjaan')->nullable();
            $table->string('no_hp_ortu')->nullable();
            $table->timestamps();
            
            // Kunci Foreign Key agar data terhubung erat dengan siswa
            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('orang_tua');
    }
};