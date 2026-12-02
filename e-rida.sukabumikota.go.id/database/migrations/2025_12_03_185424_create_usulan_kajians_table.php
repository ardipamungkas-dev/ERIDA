<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('usulan_kajians', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengaju');
            $table->string('kontak_pengaju')->nullable();
            $table->string('judul_usulan');
            $table->text('latar_belakang')->nullable(); // Deskripsi
            $table->string('file_tor')->nullable(); // Dokumen TOR/Proposal
            $table->enum('status', [ 'Dalam Proses', 'Disetujui', 'Ditolak'])->default('Dalam Proses');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('usulan_kajians');
    }
};