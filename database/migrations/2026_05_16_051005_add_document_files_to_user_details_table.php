<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_details', function (Blueprint $table) {
            $table->string('no_kk', 20)->nullable()->after('nik');
            $table->string('file_ktp')->nullable()->after('alamat_ktp');
            $table->string('file_kk')->nullable()->after('file_ktp');
            $table->string('file_npwp')->nullable()->after('npwp');
            $table->string('file_bpjs_kes')->nullable()->after('bpjs_kes');
            $table->string('file_bpjs_tk')->nullable()->after('bpjs_tk');
        });
    }

    public function down(): void
    {
        Schema::table('user_details', function (Blueprint $table) {
            $table->dropColumn(['no_kk', 'file_ktp', 'file_kk', 'file_npwp', 'file_bpjs_kes', 'file_bpjs_tk']);
        });
    }
};
