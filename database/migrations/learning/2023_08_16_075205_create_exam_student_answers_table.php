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
        Schema::create('exam_student_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->uuid('student_id');
            $table->timestamp('start_date');
            $table->timestamp('complete_date')->nullable();
            $table->timestamp('score_date')->nullable();
            $table->float('score', 8, 2)->nullable();
            $table->unsignedInteger('correct')->nullable();
            $table->unsignedInteger('wrong')->nullable();
            $table->unsignedInteger('empty')->nullable();
            $table->timestamp('date_created');
            $table->timestamp('date_updated');
            $table->timestamp('date_deleted')->nullable();

            // Foreign key constraints
            $table->foreign('exam_id')
                  ->references('id')
                  ->on('exams')
                  ->onDelete('cascade');

            $table->foreign('student_id')
                  ->references('user_id')  // as 'students' table primary key is 'user_id' of type uuid
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_student_answers');
    }
};
