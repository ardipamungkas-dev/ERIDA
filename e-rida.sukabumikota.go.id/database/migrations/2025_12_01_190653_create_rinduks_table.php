<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rinduks', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('gambar'); // Cover Image
            $table->string('file');   // Dokumen Rinduk
            $table->enum('status', ['Publish', 'Draft'])->default('Publish');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rinduks');
    }
};