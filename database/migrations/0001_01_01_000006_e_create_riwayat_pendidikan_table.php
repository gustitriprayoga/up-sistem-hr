<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pendidikan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->uuid('pendidikan_id');
            $table->string('nama_institusi', 200);
            $table->string('jurusan', 150)->nullable();
            $table->string('gelar', 50)->nullable();
            $table->year('tahun_masuk')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->decimal('ipk', 4, 2)->nullable();
            $table->boolean('pendidikan_terakhir')->default(false);
            $table->string('ijazah_file')->nullable();
            $table->timestamps();

            $table->foreign('pendidikan_id')->references('id')->on('pendidikan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pendidikan');
    }
};
