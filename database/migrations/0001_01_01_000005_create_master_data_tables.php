<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agama', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 50);
            $table->timestamps();
        });

        Schema::create('golongan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->string('pangkat', 100);
            $table->decimal('gaji_pokok_min', 15, 2)->default(0);
            $table->decimal('gaji_pokok_max', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('jabatan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 150);
            $table->enum('jenis', ['struktural', 'fungsional', 'dosen', 'tendik'])->default('tendik');
            $table->integer('level')->default(1);
            $table->decimal('tunjangan', 15, 2)->default(0);
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('status_kepegawaian', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('pendidikan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 10)->unique();
            $table->string('nama', 50);
            $table->integer('urutan');
            $table->timestamps();
        });

        Schema::create('bank', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank');
        Schema::dropIfExists('pendidikan');
        Schema::dropIfExists('status_kepegawaian');
        Schema::dropIfExists('jabatan');
        Schema::dropIfExists('golongan');
        Schema::dropIfExists('agama');
    }
};