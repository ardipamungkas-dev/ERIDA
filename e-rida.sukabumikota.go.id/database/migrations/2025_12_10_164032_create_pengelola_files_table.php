<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengelola_files', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->integer('tahun');
            $table->string('file_path');
            // Jika Anda menambahkan kolom 'status' sebelumnya, tambahkan lagi di sini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengelola_files');
    }
};
