<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_pelatihan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 100);
            $table->enum('jenis', ['internal', 'eksternal', 'online', 'seminar', 'workshop'])->default('internal');
            $table->timestamps();
        });

        Schema::create('pelatihan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 200);
            $table->uuid('jenis_pelatihan_id');
            $table->string('penyelenggara', 200)->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('jam_pelatihan')->nullable();
            $table->string('tempat', 200)->nullable();
            $table->decimal('biaya', 15, 2)->default(0);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->foreign('jenis_pelatihan_id')->references('id')->on('jenis_pelatihan');
        });

        Schema::create('peserta_pelatihan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pelatihan_id');
            $table->uuid('user_detail_id');
            $table->enum('status', ['diusulkan', 'disetujui', 'mengikuti', 'lulus', 'tidak_lulus'])->default('diusulkan');
            $table->decimal('nilai', 5, 2)->nullable();
            $table->string('sertifikat_file')->nullable();
            $table->string('no_sertifikat', 100)->nullable();
            $table->timestamps();

            $table->foreign('pelatihan_id')->references('id')->on('pelatihan')->cascadeOnDelete();
            $table->foreign('user_detail_id')->references('id')->on('user_details');
            $table->unique(['pelatihan_id', 'user_detail_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_pelatihan');
        Schema::dropIfExists('pelatihan');
        Schema::dropIfExists('jenis_pelatihan');
    }
};