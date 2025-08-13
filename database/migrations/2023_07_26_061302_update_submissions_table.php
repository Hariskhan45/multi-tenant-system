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
        // Create 'submission_versions' table
        Schema::create('submission_versions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('submission_id')->constrained()->onDelete('cascade');
            $table->json('data')->nullable();
            $table->string('pdf')->nullable();
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_deleted')->nullable();
        });

        // Updating the existing 'submissions' table
        Schema::table('submissions', function (Blueprint $table) {
            $table->foreignId('prev_stage_id')->nullable()->constrained('stages')->onDelete('set null');
            $table->dropColumn(['status_form', 'written_undertaking']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back the removed columns in 'submissions' table
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('status_form')->nullable();
            $table->string('written_undertaking')->nullable();
            $table->dropColumn('prev_stage_id');
        });

        // Drop the 'submission_versions' table
        Schema::dropIfExists('submission_versions');
    }
};
