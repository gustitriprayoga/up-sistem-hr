<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontak_darurat_user', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_detail_id')->constrained('user_details')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('hubungan', 50);
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_darurat_user');
    }
};
