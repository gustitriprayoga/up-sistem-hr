<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komponen_gaji', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->enum('jenis', ['pendapatan', 'potongan']);
            $table->enum('tipe', ['tetap', 'variabel', 'persentase'])->default('tetap');
            $table->decimal('nilai_default', 15, 2)->default(0);
            $table->boolean('kena_pajak')->default(false);
            $table->boolean('kena_bpjs')->default(false);
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('konfigurasi_gaji_pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_detail_id');
            $table->uuid('komponen_gaji_id');
            $table->decimal('nilai', 15, 2)->default(0);
            $table->date('berlaku_mulai');
            $table->date('berlaku_sampai')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->foreign('user_detail_id')->references('id')->on('user_details')->cascadeOnDelete();
            $table->foreign('komponen_gaji_id')->references('id')->on('komponen_gaji');
        });

        Schema::create('penggajian', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('bulan');
            $table->integer('tahun');
            $table->enum('status', ['draft', 'diproses', 'disetujui', 'dibayar'])->default('draft');
            $table->date('tanggal_bayar')->nullable();
            $table->uuid('dibuat_oleh')->nullable();
            $table->uuid('disetujui_oleh')->nullable();
            $table->timestamps();

            $table->unique(['bulan', 'tahun']);
        });

        Schema::create('detail_penggajian', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('penggajian_id');
            $table->uuid('user_detail_id');
            $table->decimal('gaji_pokok', 15, 2)->default(0);
            $table->decimal('total_pendapatan', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->decimal('gaji_bersih', 15, 2)->default(0);
            $table->decimal('pajak_pph21', 15, 2)->default(0);
            $table->decimal('potongan_bpjs_kes', 15, 2)->default(0);
            $table->decimal('potongan_bpjs_tk', 15, 2)->default(0);
            $table->boolean('sudah_ditransfer')->default(false);
            $table->string('no_rekening_tujuan', 30)->nullable();
            $table->string('bank_tujuan', 50)->nullable();
            $table->timestamps();

            $table->foreign('penggajian_id')->references('id')->on('penggajian')->cascadeOnDelete();
            $table->foreign('user_detail_id')->references('id')->on('user_details');
            $table->unique(['penggajian_id', 'user_detail_id']);
        });

        Schema::create('item_penggajian', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('detail_penggajian_id');
            $table->uuid('komponen_gaji_id');
            $table->string('nama_komponen', 100);
            $table->enum('jenis', ['pendapatan', 'potongan']);
            $table->decimal('nilai', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('detail_penggajian_id')->references('id')->on('detail_penggajian')->cascadeOnDelete();
            $table->foreign('komponen_gaji_id')->references('id')->on('komponen_gaji');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_penggajian');
        Schema::dropIfExists('detail_penggajian');
        Schema::dropIfExists('penggajian');
        Schema::dropIfExists('konfigurasi_gaji_pegawai');
        Schema::dropIfExists('komponen_gaji');
    }
};