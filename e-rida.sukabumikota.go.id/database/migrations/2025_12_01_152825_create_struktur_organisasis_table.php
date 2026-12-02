<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('struktur_organisasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Nama orang
            $table->string('jabatan'); // Jabatan (Misal: Kepala Bidang)
            $table->text('deskripsi')->nullable(); // Opsional: Quote atau Bio singkat
            $table->string('gambar')->nullable(); // Foto Profil
            $table->string('social_fb')->nullable(); // Link Facebook (Opsional)
            $table->string('social_ig')->nullable(); // Link Instagram (Opsional)
            $table->string('social_linkedin')->nullable(); // Link LinkedIn (Opsional)
            $table->enum('status', ['Publish', 'Draft'])->default('Publish');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('struktur_organisasis');
    }
};