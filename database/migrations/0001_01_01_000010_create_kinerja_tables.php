<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_penilaian', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 100);
            $table->enum('jenis', ['tahunan', 'semesteran', 'triwulan'])->default('tahunan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });

        Schema::create('penilaian_kinerja', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->uuid('periode_id');
            $table->uuid('penilai_id')->nullable();
            $table->decimal('nilai_skp', 5, 2)->nullable();
            $table->decimal('nilai_perilaku', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->enum('predikat', [
                'sangat_baik', 'baik', 'cukup', 'kurang', 'sangat_kurang'
            ])->nullable();
            $table->text('catatan_penilai')->nullable();
            $table->text('catatan_pegawai')->nullable();
            $table->enum('status', ['draft', 'diajukan', 'dinilai', 'selesai'])->default('draft');
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->foreign('periode_id')->references('id')->on('periode_penilaian');
            $table->foreign('penilai_id')->references('id')->on('user_details')->nullOnDelete();
            $table->unique(['user_detail_id', 'periode_id']);
        });

        Schema::create('target_kinerja', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('penilaian_id');
            $table->string('uraian_kegiatan', 255);
            $table->string('satuan', 50);
            $table->decimal('target_kuantitas', 10, 2);
            $table->decimal('realisasi_kuantitas', 10, 2)->default(0);
            $table->decimal('nilai', 5, 2)->nullable();
            $table->timestamps();

            $table->foreign('penilaian_id')->references('id')->on('penilaian_kinerja')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_kinerja');
        Schema::dropIfExists('penilaian_kinerja');
        Schema::dropIfExists('periode_penilaian');
    }
};