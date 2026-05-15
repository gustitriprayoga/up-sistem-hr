<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_lengkap', 150);
            $table->string('nama_panggilan', 50)->nullable();
            $table->string('nik', 20)->unique()->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->uuid('agama_id')->nullable();
            $table->enum('status_perkawinan', ['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])->default('belum_kawin');
            $table->integer('jumlah_tanggungan')->default(0);
            $table->string('no_hp', 20)->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('email_kampus', 100)->nullable();
            $table->text('alamat_ktp')->nullable();
            
            // Wilayah
            $table->char('provinsi_id', 2)->nullable();
            $table->string('provinsi')->nullable();
            $table->char('kabupaten_id', 4)->nullable();
            $table->string('kabupaten')->nullable();
            $table->char('kecamatan_id', 7)->nullable();
            $table->string('kecamatan')->nullable();
            $table->char('kelurahan_id', 10)->nullable();
            $table->string('kelurahan')->nullable();
            
            $table->text('alamat_domisili')->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->uuid('bank_id')->nullable();
            $table->string('no_rekening', 30)->nullable();
            $table->string('nama_rekening', 150)->nullable();
            $table->string('npwp', 20)->nullable();
            $table->string('bpjs_kes', 30)->nullable();
            $table->string('bpjs_tk', 30)->nullable();
            $table->string('foto')->nullable();
            $table->string('tanda_tangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('agama_id')->references('id')->on('agama')->nullOnDelete();
            $table->foreign('bank_id')->references('id')->on('bank')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};
