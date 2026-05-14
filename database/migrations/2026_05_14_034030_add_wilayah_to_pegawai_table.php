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
        Schema::table('pegawai', function (Blueprint $table) {
            $table->string('provinsi_id', 10)->nullable()->after('alamat_ktp');
            $table->string('provinsi', 100)->nullable()->after('provinsi_id');
            $table->string('kabupaten_id', 10)->nullable()->after('provinsi');
            $table->string('kabupaten', 100)->nullable()->after('kabupaten_id');
            $table->string('kecamatan_id', 10)->nullable()->after('kabupaten');
            $table->string('kecamatan', 100)->nullable()->after('kecamatan_id');
            $table->string('kelurahan_id', 15)->nullable()->after('kecamatan');
            $table->string('kelurahan', 100)->nullable()->after('kelurahan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropColumn([
                'provinsi_id', 'provinsi', 
                'kabupaten_id', 'kabupaten', 
                'kecamatan_id', 'kecamatan', 
                'kelurahan_id', 'kelurahan'
            ]);
        });
    }
};
