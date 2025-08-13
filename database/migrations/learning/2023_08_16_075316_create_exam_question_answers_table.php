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
        Schema::create('exam_question_answers', function (Blueprint $table) {
            $table->id();
            $table->text('answer');
            $table->string('attachment_path')->nullable();
            $table->unsignedBigInteger('exam_question_id');
            $table->unsignedBigInteger('exam_student_answers_id');
            $table->unsignedInteger('score')->nullable();
            $table->boolean('correct')->default(false);
            $table->timestamp('date_created');
            $table->timestamp('date_updated');
            $table->timestamp('date_deleted')->nullable();

            // Foreign key constraints
            $table->foreign('exam_question_id')
                  ->references('id')
                  ->on('exam_questions')
                  ->onDelete('cascade');

            $table->foreign('exam_student_answers_id')
                  ->references('id')
                  ->on('exam_student_answers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_question_answers');
    }
};
