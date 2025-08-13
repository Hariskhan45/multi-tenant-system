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
        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('homework_id');
            $table->uuid('student_id');
            $table->text('description')->nullable();
            $table->string('attachment_path')->nullable();
            $table->timestamp('submission_date');
            $table->timestamp('score_date')->nullable();
            $table->float('score', 8, 2)->nullable(); // Adjust the precision and scale as required
            $table->timestamp('date_created');
            $table->timestamp('date_updated');
            $table->timestamp('date_deleted')->nullable();

            // Foreign key constraints
            $table->foreign('homework_id')
                  ->references('id')
                  ->on('homeworks')
                  ->onDelete('cascade');

            $table->foreign('student_id')
                  ->references('user_id')  // Assuming 'students' table primary key is 'user_id' of type uuid
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homework_submissions');
    }
};
