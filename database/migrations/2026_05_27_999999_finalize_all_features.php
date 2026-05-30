<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modul Gaji (Rapel & Bonus)
        if (!Schema::hasTable('rapel_gajis')) {
            Schema::create('rapel_gajis', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('user_detail_id')->constrained('user_details')->onDelete('cascade');
                $table->integer('bulan_mulai'); $table->integer('tahun_mulai');
                $table->integer('bulan_sampai'); $table->integer('tahun_sampai');
                $table->decimal('selisih_per_bulan', 15, 2);
                $table->decimal('total_rapel', 15, 2);
                $table->string('keterangan')->nullable();
                $table->boolean('sudah_dibayar')->default(false);
                $table->foreignUuid('penggajian_id')->nullable()->constrained('penggajian')->onDelete('set null');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('bonus_gajis')) {
            Schema::create('bonus_gajis', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('user_detail_id')->constrained('user_details')->onDelete('cascade');
                $table->string('nama_bonus');
                $table->enum('jenis', ['thr', 'bonus', 'insentif']);
                $table->decimal('nilai', 15, 2);
                $table->integer('bulan'); $table->integer('tahun');
                $table->boolean('sudah_dibayar')->default(false);
                $table->foreignUuid('penggajian_id')->nullable()->constrained('penggajian')->onDelete('set null');
                $table->timestamps();
            });
        }

        // 2. Modul Kinerja (SKP & Evaluasi)
        if (!Schema::hasTable('skp_targets')) {
            Schema::create('skp_targets', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('user_detail_id')->constrained('user_details')->onDelete('cascade');
                $table->string('judul_target');
                $table->text('deskripsi')->nullable();
                $table->integer('tahun'); $table->integer('semester')->default(1);
                $table->integer('target_kuantitas'); $table->string('satuan_kuantitas');
                $table->integer('target_kualitas')->default(100);
                $table->enum('status', ['draft', 'approved', 'revision'])->default('draft');
                $table->foreignUuid('approved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('kinerja_pegawai')) {
            Schema::create('kinerja_pegawai', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('skp_target_id')->constrained('skp_targets')->onDelete('cascade');
                $table->integer('realisasi_kuantitas')->default(0);
                $table->integer('realisasi_kualitas')->default(0);
                $table->decimal('nilai_capaian', 5, 2)->nullable();
                $table->text('umpan_balik_atasan')->nullable();
                $table->enum('predikat', ['sangat_baik', 'baik', 'cukup', 'kurang', 'sangat_kurang'])->nullable();
                $table->timestamps();
            });
        }

        // 3. Modul Akademik (Beban Mengajar)
        if (!Schema::hasTable('beban_mengajar')) {
            Schema::create('beban_mengajar', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('user_detail_id')->constrained('user_details')->onDelete('cascade');
                $table->string('kode_matkul'); $table->string('nama_matkul');
                $table->integer('sks'); $table->string('semester');
                $table->decimal('honor_per_sks', 15, 2)->default(0);
                $table->decimal('total_honor', 15, 2)->default(0);
                $table->boolean('is_paid')->default(false);
                $table->timestamps();
            });
        }

        // 4. Modul Rekrutmen
        if (!Schema::hasTable('lowongan_kerja')) {
            Schema::create('lowongan_kerja', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('judul_posisi'); $table->text('deskripsi_pekerjaan');
                $table->text('kualifikasi'); $table->enum('tipe', ['dosen', 'tendik', 'kontrak']);
                $table->date('tanggal_tutup'); $table->enum('status', ['buka', 'tutup', 'arsip'])->default('buka');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pelamar')) {
            Schema::create('pelamar', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('lowongan_id')->constrained('lowongan_kerja')->onDelete('cascade');
                $table->string('nama_lengkap'); $table->string('email')->unique();
                $table->string('no_hp'); $table->string('file_cv')->nullable();
                $table->enum('status_seleksi', ['administrasi', 'wawancara', 'tes_kompetensi', 'diterima', 'ditolak'])->default('administrasi');
                $table->timestamps();
            });
        }

        // 5. Modul Pelatihan
        if (!Schema::hasTable('pelatihan')) {
            Schema::create('pelatihan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('nama_pelatihan');
                $table->enum('kategori', ['teknis', 'manajerial', 'fungsional', 'sosio_kultural']);
                $table->string('penyelenggara'); $table->string('lokasi')->nullable();
                $table->date('tanggal_mulai'); $table->date('tanggal_selesai');
                $table->integer('durasi_jam'); $table->integer('kuota')->default(0);
                $table->enum('status', ['rencana', 'berjalan', 'selesai', 'batal'])->default('rencana');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('peserta_pelatihan')) {
            Schema::create('peserta_pelatihan', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('pelatihan_id')->constrained('pelatihan')->onDelete('cascade');
                $table->foreignUuid('user_detail_id')->constrained('user_details')->onDelete('cascade');
                $table->enum('status_pendaftaran', ['pending', 'approved', 'rejected'])->default('pending');
                $table->boolean('kehadiran')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_pelatihan');
        Schema::dropIfExists('pelatihan');
        Schema::dropIfExists('pelamar');
        Schema::dropIfExists('lowongan_kerja');
        Schema::dropIfExists('beban_mengajar');
        Schema::dropIfExists('kinerja_pegawai');
        Schema::dropIfExists('skp_targets');
        Schema::dropIfExists('bonus_gajis');
        Schema::dropIfExists('rapel_gajis');
    }
};
