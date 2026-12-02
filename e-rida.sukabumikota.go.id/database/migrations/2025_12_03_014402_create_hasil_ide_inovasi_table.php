<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
     Schema::create('HasilInovasis', function (Blueprint $table) {
    $table->id();
    $table->string('judul_inovasi');
    $table->text('deskripsi_inovasi');
    $table->text('manfaat_inovasi');
    $table->string('instansi');
    $table->string('email');
    $table->string('phone')->nullable();
    $table->string('file_pendukung')->nullable();
    // Status untuk approval
    $table->enum('status', ['Diajukan', 'Disetujui', 'Ditolak'])->default('Diajukan');
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('hasil_penelitians');
    }
};