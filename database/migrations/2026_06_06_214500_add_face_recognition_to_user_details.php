<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add face recognition columns to user_details
        Schema::table('user_details', function (Blueprint $table) {
            $table->text('face_descriptor')->nullable()
                  ->comment('128-dimensional face encoding as JSON array');
            
            $table->timestamp('face_enrolled_at')->nullable()
                  ->comment('When user completed face enrollment');
            
            $table->boolean('face_recognition_enabled')->default(false)
                  ->comment('Whether user has enabled face recognition');
            
            $table->boolean('face_recognition_consent')->default(false)
                  ->comment('User consent for biometric data processing');
            
            $table->timestamp('face_consent_at')->nullable()
                  ->comment('When user gave consent');
            
            $table->integer('face_enrollment_photos')->default(0)
                  ->comment('Number of enrollment photos taken');
        });

        // Update presensi table - add face_recognition to metode enum
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE presensi DROP CONSTRAINT IF EXISTS presensi_metode_check");
            DB::statement("ALTER TABLE presensi ADD CONSTRAINT presensi_metode_check CHECK (metode IN ('fingerprint', 'rfid', 'face_recognition', 'manual', 'mobile'))");
            DB::statement("ALTER TABLE presensi ALTER COLUMN metode SET DEFAULT 'manual'");
        } elseif (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE presensi MODIFY COLUMN metode ENUM('fingerprint', 'rfid', 'face_recognition', 'manual', 'mobile') DEFAULT 'manual'");
        }
        
        Schema::table('presensi', function (Blueprint $table) {
            $table->decimal('face_confidence', 5, 2)->nullable()
                  ->comment('Face recognition confidence score (0-100)');
            
            $table->json('face_metadata')->nullable()
                  ->comment('Additional face recognition metadata');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_details', function (Blueprint $table) {
            $table->dropColumn([
                'face_descriptor',
                'face_enrolled_at',
                'face_recognition_enabled',
                'face_recognition_consent',
                'face_consent_at',
                'face_enrollment_photos'
            ]);
        });

        // Revert presensi metode enum
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE presensi DROP CONSTRAINT IF EXISTS presensi_metode_check");
            DB::statement("ALTER TABLE presensi ADD CONSTRAINT presensi_metode_check CHECK (metode IN ('fingerprint', 'rfid', 'manual', 'mobile'))");
            DB::statement("ALTER TABLE presensi ALTER COLUMN metode SET DEFAULT 'manual'");
        } elseif (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE presensi MODIFY COLUMN metode ENUM('fingerprint', 'rfid', 'manual', 'mobile') DEFAULT 'manual'");
        }
        
        Schema::table('presensi', function (Blueprint $table) {
            $table->dropColumn([
                'face_confidence',
                'face_metadata'
            ]);
        });
    }
};
