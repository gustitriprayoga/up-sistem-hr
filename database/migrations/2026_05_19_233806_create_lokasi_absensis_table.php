<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lokasi_absensis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama')->comment('Nama lokasi, contoh: Kampus 1 - Bangkinang');
            $table->text('alamat')->nullable()->comment('Alamat lengkap lokasi');
            $table->decimal('latitude', 10, 8)->comment('Koordinat latitude');
            $table->decimal('longitude', 11, 8)->comment('Koordinat longitude');
            $table->integer('radius')->default(200)->comment('Radius validasi dalam meter');
            $table->boolean('aktif')->default(true)->comment('Status aktif/nonaktif');
            $table->integer('urutan')->default(0)->comment('Urutan tampil di UI');
            $table->timestamps();
            
            $table->index(['aktif', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi_absensis');
    }
};
