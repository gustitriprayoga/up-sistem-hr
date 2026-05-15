<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_cuti', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->integer('maks_hari')->nullable();
            $table->boolean('berbayar')->default(true);
            $table->boolean('perlu_dokumen')->default(false);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kuota_cuti', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->uuid('jenis_cuti_id');
            $table->integer('tahun');
            $table->integer('kuota');
            $table->integer('terpakai')->default(0);
            $table->integer('sisa')->storedAs('kuota - terpakai');
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->foreign('jenis_cuti_id')->references('id')->on('jenis_cuti');
            $table->unique(['user_detail_id', 'jenis_cuti_id', 'tahun']);
        });

        Schema::create('pengajuan_cuti', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('no_pengajuan', 50)->unique();
            $table->uuid('user_detail_id');
            $table->uuid('jenis_cuti_id');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('jumlah_hari');
            $table->text('alasan');
            $table->string('dokumen_pendukung')->nullable();
            $table->uuid('pejabat_pengganti_id')->nullable();
            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak', 'dibatalkan'])->default('draft');
            $table->uuid('disetujui_oleh')->nullable();
            $table->datetime('disetujui_pada')->nullable();
            $table->text('catatan_atasan')->nullable();
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->foreign('jenis_cuti_id')->references('id')->on('jenis_cuti');
            $table->foreign('pejabat_pengganti_id')->references('id')->on('user_details')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_cuti');
        Schema::dropIfExists('kuota_cuti');
        Schema::dropIfExists('jenis_cuti');
    }
};