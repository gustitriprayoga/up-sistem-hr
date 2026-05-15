<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kerja', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 100);
            $table->time('jam_masuk');
            $table->time('jam_keluar');
            $table->time('toleransi_terlambat')->default('00:15:00');
            $table->integer('total_jam_kerja');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('jadwal_pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->uuid('jadwal_kerja_id');
            $table->date('tanggal');
            $table->enum('hari', ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])->nullable();
            $table->boolean('libur')->default(false);
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->foreign('jadwal_kerja_id')->references('id')->on('jadwal_kerja');
            $table->unique(['user_detail_id', 'tanggal']);
        });

        Schema::create('hari_libur', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 150);
            $table->date('tanggal');
            $table->enum('jenis', ['nasional', 'kampus', 'cuti_bersama'])->default('nasional');
            $table->integer('tahun');
            $table->timestamps();

            $table->index(['tanggal', 'tahun']);
        });

        Schema::create('presensi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->decimal('latitude_masuk', 10, 8)->nullable();
            $table->decimal('longitude_masuk', 11, 8)->nullable();
            $table->decimal('latitude_keluar', 10, 8)->nullable();
            $table->decimal('longitude_keluar', 11, 8)->nullable();
            $table->string('foto_masuk')->nullable();
            $table->string('foto_keluar')->nullable();
            $table->enum('metode', ['fingerprint', 'rfid', 'face_recognition', 'manual', 'mobile'])->default('manual');
            $table->integer('terlambat')->default(0);
            $table->integer('pulang_awal')->default(0);
            $table->enum('status', [
                'hadir', 'terlambat', 'alpha', 'cuti', 'izin',
                'sakit', 'dinas_luar', 'libur', 'wfh'
            ])->default('alpha');
            $table->text('keterangan')->nullable();
            $table->boolean('diverifikasi')->default(false);
            $table->uuid('diverifikasi_oleh')->nullable();
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->unique(['user_detail_id', 'tanggal']);
            $table->index(['tanggal', 'status']);
        });

        Schema::create('rekapitulasi_presensi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->integer('bulan');
            $table->integer('tahun');
            $table->integer('hadir')->default(0);
            $table->integer('terlambat')->default(0);
            $table->integer('alpha')->default(0);
            $table->integer('cuti')->default(0);
            $table->integer('izin')->default(0);
            $table->integer('sakit')->default(0);
            $table->integer('dinas_luar')->default(0);
            $table->integer('wfh')->default(0);
            $table->integer('total_menit_terlambat')->default(0);
            $table->integer('hari_kerja_efektif')->default(0);
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->unique(['user_detail_id', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekapitulasi_presensi');
        Schema::dropIfExists('presensi');
        Schema::dropIfExists('hari_libur');
        Schema::dropIfExists('jadwal_pegawai');
        Schema::dropIfExists('jadwal_kerja');
    }
};