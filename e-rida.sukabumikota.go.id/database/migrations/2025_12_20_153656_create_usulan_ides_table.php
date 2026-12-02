<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      Schema::create('usulan_ides', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->text('identifikasi_masalah');
        $table->text('tujuan_penelitian');
        $table->string('instansi');
        $table->string('nama');
        $table->string('email');
        $table->string('no_handphone')->nullable();
        $table->string('image')->nullable();
        $table->string('tor')->nullable();
        $table->enum('status', ['Diajukan', 'Disetujui', 'Ditolak'])->default('Diajukan');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usulan_ides');
    }
};
