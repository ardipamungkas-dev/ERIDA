<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inovasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_inovasi');
            $table->string('tahapan_inovasi'); // Inisiatif, Uji Coba, Penerapan
            $table->string('urusan_pemerintahan'); // Kesehatan, Pariwisata, dll
            $table->string('perangkat_daerah')->default('Admin'); // Instansi/BUMD
            $table->date('waktu_uji_coba')->nullable();
            $table->date('waktu_penerapan')->nullable();
            $table->integer('skor_kematangan')->nullable();
            $table->text('deskripsi')->nullable(); // Untuk detail inovasi
            $table->enum('status', ['Publish', 'Draft', 'Submitted'])->default('Draft');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inovasis');
    }
};