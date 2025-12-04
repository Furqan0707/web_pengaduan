<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // UBAH 'pengaduan' JADI 'pengaduans' (TAMBAH S)
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('nim');
            $table->string('nama');
            $table->string('email')->nullable();
            $table->string('judul_laporan');
            $table->text('isi_laporan');
            $table->string('gambar')->nullable();
            $table->date('tanggal_kejadian')->nullable();
            $table->string('status')->default('menunggu');
            $table->text('tanggapan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // UBAH INI JUGA
        Schema::dropIfExists('pengaduans');
    }
};