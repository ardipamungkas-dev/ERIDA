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
            if (!Schema::hasColumn('inovasi_daerahs', 'jenis_inovasi')) {
                $table->enum('jenis_inovasi', ['Digital', 'Non Digital'])->default('Digital')->after('nama_inisiator');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'nama_inisiator')) {
                $table->string('nama_inisiator')->nullable()->after('inisiator_inovasi');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'klasifikasi_inovasi')) {
                $table->enum('klasifikasi_inovasi', ['Inovasi Perangkat Daerah', 'Inovasi Desa dan Kelurahan', 'Inovasi Masyarakat'])->default('Inovasi Perangkat Daerah')->after('jenis_inovasi');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'bentuk_inovasi')) {
                $table->string('bentuk_inovasi')->nullable()->after('klasifikasi_inovasi');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'asta_cita')) {
                $table->text('asta_cita')->nullable()->after('bentuk_inovasi');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'klaster_pkpn')) {
                $table->string('klaster_pkpn')->nullable()->after('asta_cita');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'sub_klaster_pkpn')) {
                $table->string('sub_klaster_pkpn')->nullable()->after('klaster_pkpn');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'urusan_pemerintahan_utama')) {
                $table->string('urusan_pemerintahan_utama')->nullable()->after('sub_klaster_pkpn');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'jenis_urusan')) {
                $table->string('jenis_urusan')->nullable()->after('urusan_pemerintahan_utama');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'waktu_uji_coba')) {
                $table->date('waktu_uji_coba')->nullable()->after('jenis_urusan');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'waktu_penerapan')) {
                $table->date('waktu_penerapan')->nullable()->after('waktu_uji_coba');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'is_perkembangan')) {
                $table->boolean('is_perkembangan')->default(false)->after('waktu_penerapan');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'rancang_bangun')) {
                $table->text('rancang_bangun')->nullable()->after('is_perkembangan');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'tujuan_inovasi')) {
                $table->text('tujuan_inovasi')->nullable()->after('rancang_bangun');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'manfaat_diperoleh')) {
                $table->text('manfaat_diperoleh')->nullable()->after('tujuan_inovasi');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'hasil_inovasi')) {
                $table->text('hasil_inovasi')->nullable()->after('manfaat_diperoleh');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'file_anggaran')) {
                $table->string('file_anggaran')->nullable()->after('hasil_inovasi');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'file_profil_bisnis')) {
                $table->string('file_profil_bisnis')->nullable()->after('file_anggaran');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'file_haki')) {
                $table->string('file_haki')->nullable()->after('file_profil_bisnis');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'file_penghargaan')) {
                $table->string('file_penghargaan')->nullable()->after('file_haki');
            }
            if (!Schema::hasColumn('inovasi_daerahs', 'is_penghargaan')) {
                $table->boolean('is_penghargaan')->default(false)->after('file_penghargaan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inovasi_daerahs', function (Blueprint $table) {
            $columns = [
                'jenis_inovasi', 'nama_inisiator', 'klasifikasi_inovasi', 'bentuk_inovasi',
                'asta_cita', 'klaster_pkpn', 'sub_klaster_pkpn', 'urusan_pemerintahan_utama',
                'jenis_urusan', 'waktu_uji_coba', 'waktu_penerapan', 'is_perkembangan',
                'rancang_bangun', 'tujuan_inovasi', 'manfaat_diperoleh', 'hasil_inovasi',
                'file_anggaran', 'file_profil_bisnis', 'file_haki', 'file_penghargaan', 'is_penghargaan'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('inovasi_daerahs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};