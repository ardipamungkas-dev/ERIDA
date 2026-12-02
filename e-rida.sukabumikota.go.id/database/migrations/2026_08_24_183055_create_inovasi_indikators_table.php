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
        Schema::create('inovasi_indikators', function (Blueprint $table) {
    $table->id();
    $table->foreignId('inovasi_id')->constrained('inovasi_daerahs')->onDelete('cascade');
    $table->integer('no_indikator');
    $table->string('informasi_terpilih')->nullable();
    $table->decimal('bobot', 5, 2)->default(0.00);
    $table->string('file_path')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inovasi_indikators');
    }
};
