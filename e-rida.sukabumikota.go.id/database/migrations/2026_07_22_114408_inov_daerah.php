<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inovasi_daerahs', function (Blueprint $table) {
            $table->id();
            
            // I. IDENTITAS INOVASI
            $table->string('nama_pemda')->default('Kota Sukabumi');
            $table->string('nama_inovasi');
            $table->string('nama_akun')->nullable();
            $table->string('koordinat')->nullable();
            $table->enum('tahapan_inovasi', ['Inisiatif', 'Uji Coba', 'Penerapan'])->default('Inisiatif');
            $table->enum('inisiator_inovasi', ['Kepala Daerah', 'Anggota DPRD', 'OPD', 'ASN', 'Masyarakat'])->default('OPD');
            $table->string('nama_inisiator')->nullable();
            $table->enum('jenis_inovasi', ['Digital', 'Non Digital'])->default('Digital');

            // II. KLASIFIKASI & URUSAN
            $table->enum('klasifikasi_inovasi', ['Inovasi Perangkat Daerah', 'Inovasi Desa dan Kelurahan', 'Inovasi Masyarakat'])->default('Inovasi Perangkat Daerah');
            $table->string('bentuk_inovasi')->nullable();
            $table->text('asta_cita')->nullable(); // Tematik 1 - 8
            $table->string('klaster_pkpn')->nullable();
            $table->string('sub_klaster_pkpn')->nullable();
            $table->string('urusan_pemerintahan_utama')->nullable();
            $table->string('jenis_urusan')->nullable(); // Untuk kriteria filter

            // III. WAKTU PELAKSANAAN
            $table->date('waktu_uji_coba')->nullable();
            $table->date('waktu_penerapan')->nullable();
            $table->boolean('is_perkembangan')->default(false); // YA / TIDAK

            // IV. DESKRIPSI SUBSTANSI
            $table->text('rancang_bangun')->nullable(); // Minimal 300 kata
            $table->text('tujuan_inovasi')->nullable();
            $table->text('manfaat_diperoleh')->nullable();
            $table->text('hasil_inovasi')->nullable();

            // V. DOKUMEN PENDUKUNG (PATH FILE)
            $table->string('file_anggaran')->nullable();
            $table->string('file_profil_bisnis')->nullable();
            $table->string('file_haki')->nullable();
            $table->string('file_penghargaan')->nullable();

            $table->boolean('is_penghargaan')->default(false);
            $table->enum('status', ['Publish', 'Draft'])->default('Publish');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inovasi_daerahs');
    }
};