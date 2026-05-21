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
        Schema::table('lokasi_absensis', function (Blueprint $table) {
            $table->time('jam_buka')->nullable()->after('radius')->comment('Jam mulai diperbolehkan absen (opsional)');
            $table->time('jam_tutup')->nullable()->after('jam_buka')->comment('Jam akhir diperbolehkan absen (opsional)');
            $table->boolean('berlaku_semua_unit')->default(true)->after('jam_tutup')->comment('Jika true, semua unit bisa absen disini');
        });

        // Tabel pivot untuk Many-to-Many Lokasi <-> Unit Kerja
        Schema::create('lokasi_absensi_unit_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('lokasi_absensi_id')->constrained('lokasi_absensis')->cascadeOnDelete();
            $table->foreignUuid('unit_kerja_id')->constrained('unit_kerja')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi_absensi_unit_kerja');
        
        Schema::table('lokasi_absensis', function (Blueprint $table) {
            $table->dropColumn(['jam_buka', 'jam_tutup', 'berlaku_semua_unit']);
        });
    }
};
