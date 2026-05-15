<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_dokumen', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('dokumen_pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->uuid('jenis_dokumen_id');
            $table->string('no_dokumen', 100)->nullable();
            $table->string('judul', 200);
            $table->date('tanggal_dokumen')->nullable();
            $table->date('tanggal_berlaku')->nullable();
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->string('file', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->foreign('jenis_dokumen_id')->references('id')->on('jenis_dokumen');
            $table->index(['user_detail_id', 'jenis_dokumen_id']);
        });

        Schema::create('penghargaan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->string('jenis', 100);
            $table->string('nama', 200);
            $table->string('pemberi', 150)->nullable();
            $table->date('tanggal');
            $table->string('file_sk')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
        });

        Schema::create('sanksi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->enum('jenis', [
                'teguran_lisan', 'teguran_tertulis', 'pernyataan_tidak_puas',
                'penundaan_kenaikan_gaji', 'penundaan_kenaikan_pangkat',
                'penurunan_pangkat', 'pembebasan_jabatan', 'pemberhentian'
            ]);
            $table->text('alasan');
            $table->string('no_sk', 100)->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('file_sk')->nullable();
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanksi');
        Schema::dropIfExists('penghargaan');
        Schema::dropIfExists('dokumen_pegawai');
        Schema::dropIfExists('jenis_dokumen');
    }
};