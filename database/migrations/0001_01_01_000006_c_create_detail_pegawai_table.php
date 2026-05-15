<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->string('nip', 30)->unique()->nullable();
            $table->string('jabatan_struktural', 150)->nullable();
            $table->string('jabatan_fungsional', 150)->nullable();
            $table->string('divisi', 150)->nullable();
            $table->string('unit_kerja', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pegawai');
    }
};
