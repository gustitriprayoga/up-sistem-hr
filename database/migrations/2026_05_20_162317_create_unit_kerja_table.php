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
        Schema::create('unit_kerja', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 20)->unique();
            $table->string('nama', 150);
            $table->enum('jenis', ['rektorat', 'fakultas', 'jurusan', 'lembaga', 'upt', 'biro'])->default('biro');
            $table->uuid('parent_id')->nullable();
            $table->uuid('kepala_unit_id')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Foreign keys are added after the table exists: PostgreSQL rejects a
        // self-referencing FK inside the CREATE TABLE because the primary key
        // constraint is not in place yet when the FK is compiled.
        Schema::table('unit_kerja', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('unit_kerja')->nullOnDelete();
            $table->foreign('kepala_unit_id')->references('id')->on('user_details')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_kerja');
    }
};
