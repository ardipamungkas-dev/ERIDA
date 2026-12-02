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
        Schema::table('inovasi_daerahs', function (Blueprint $table) {
            if (!Schema::hasColumn('inovasi_daerahs', 'inisiator_inovasi')) {
                $table->enum('inisiator_inovasi', ['Kepala Daerah', 'Anggota DPRD', 'OPD', 'ASN', 'Masyarakat'])
                      ->default('OPD')
                      ->after('tahapan_inovasi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inovasi_daerahs', function (Blueprint $table) {
            if (Schema::hasColumn('inovasi_daerahs', 'inisiator_inovasi')) {
                $table->dropColumn('inisiator_inovasi');
            }
        });
    }
};