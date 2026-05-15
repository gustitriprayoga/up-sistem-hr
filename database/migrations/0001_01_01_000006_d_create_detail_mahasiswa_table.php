<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_mahasiswa', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->string('nim', 30)->unique();
            $table->integer('semester')->default(1);
            $table->string('status', 50)->default('aktif');
            $table->uuid('fakultas_id')->nullable();
            $table->uuid('prodi_id')->nullable();
            $table->integer('sks')->default(0);
            $table->timestamps();

            $table->foreign('fakultas_id')->references('id')->on('fakultas')->nullOnDelete();
            $table->foreign('prodi_id')->references('id')->on('prodi')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_mahasiswa');
    }
};
