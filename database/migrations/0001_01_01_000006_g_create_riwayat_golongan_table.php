<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_golongan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->uuid('golongan_id');
            $table->enum('jenis_kenaikan', ['reguler', 'pilihan', 'istimewa'])->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('no_sk', 100)->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->string('file_sk')->nullable();
            $table->timestamps();

            $table->foreign('golongan_id')->references('id')->on('golongan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_golongan');
    }
};
