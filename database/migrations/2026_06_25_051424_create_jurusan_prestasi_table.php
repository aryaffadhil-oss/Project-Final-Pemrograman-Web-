<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysql_prestasi')->create('jurusan_prestasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->string('jurusan_1');
            $table->string('jurusan_2')->nullable();
            $table->text('prestasi')->nullable(); 
            $table->string('bukti_prestasi')->nullable(); 
            $table->timestamps();

            $table->foreign('siswa_id')->references('id')->on('siswa_prestasi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::connection('mysql_prestasi')->dropIfExists('jurusan_prestasi');
    }
};