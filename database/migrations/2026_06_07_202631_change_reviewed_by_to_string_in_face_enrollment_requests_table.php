<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * users.id is a UUID (char/string), so reviewed_by must be a string
     * to correctly reference the reviewing admin.
     */
    public function up(): void
    {
        Schema::table('face_enrollment_requests', function (Blueprint $table) {
            $table->string('reviewed_by')->nullable()->comment('Admin user UUID who reviewed')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('face_enrollment_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('reviewed_by')->nullable()->change();
        });
    }
};
