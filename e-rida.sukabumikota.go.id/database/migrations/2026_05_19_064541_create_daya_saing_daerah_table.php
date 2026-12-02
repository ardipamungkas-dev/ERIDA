<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('daya_saing_daerah', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        $table->year('tahun');
        $table->string('judul');
        $table->string('file'); // Untuk menyimpan path file PDF
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daya_saing_daerah');
    }
};
