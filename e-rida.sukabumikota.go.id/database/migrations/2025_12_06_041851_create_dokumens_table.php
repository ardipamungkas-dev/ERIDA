<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Contoh: Kota Sukabumi Dalam Angka 2024
            $table->text('deskripsi')->nullable(); // Deskripsi singkat
            $table->string('gambar'); // Path file gambar cover
            $table->string('file');   // Path file dokumen (PDF/DOCX)
            $table->enum('status', ['Publish', 'Draft'])->default('Draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};