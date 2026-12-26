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
        Schema::create('face_enrollment_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // User requesting re-enrollment
            $table->uuid('user_detail_id'); // user_details.id is a UUID; PostgreSQL requires matching FK types
            $table->foreign('user_detail_id')
                  ->references('id')
                  ->on('user_details')
                  ->onDelete('cascade');
            
            // Request details
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('reason')->nullable()->comment('User reason for re-enrollment request');
            $table->timestamp('requested_at')->useCurrent();
            
            // Review details (filled by admin)
            $table->string('reviewed_by')->nullable()->comment('Admin user UUID who reviewed');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable()->comment('Admin notes on approval/rejection');
            
            // Metadata
            $table->timestamps();
            
            // Indexes for performance
            $table->index('user_detail_id');
            $table->index('status');
            $table->index(['status', 'requested_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('face_enrollment_requests');
    }
};
