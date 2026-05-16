<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_sertifikasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->string('nama_sertifikasi', 200);
            $table->string('penerbit', 150);
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->string('no_sertifikat', 100)->nullable();
            $table->string('file_sertifikat')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_organisasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->string('nama_organisasi', 150);
            $table->string('jabatan', 100);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_organisasi');
        Schema::dropIfExists('riwayat_sertifikasi');
    }
};
