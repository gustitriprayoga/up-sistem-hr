<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Master tabel Shift
        Schema::create('shifts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama'); // Shift Pagi, Siang, Malam, dst
            $table->string('kode')->unique(); // SHIFT-PAGI, SHIFT-MALAM
            $table->time('jam_masuk');
            $table->time('jam_keluar');
            $table->integer('toleransi_terlambat')->default(15); // dalam menit
            $table->boolean('lintas_hari')->default(false); // shift malam yang lintas hari
            $table->string('warna', 20)->default('#6366f1'); // untuk display kalender
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Penugasan Shift ke pegawai
        Schema::create('pegawai_shift', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->uuid('shift_id');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable(); // null = berlaku terus
            $table->json('hari_kerja')->nullable(); // ['senin', 'selasa', ...] atau null = semua hari
            $table->boolean('aktif')->default(true);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->onDelete('cascade');
            $table->foreign('shift_id')->references('id')->on('shifts')->onDelete('cascade');
            
            $table->index(['user_detail_id', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai_shift');
        Schema::dropIfExists('shifts');
    }
};
