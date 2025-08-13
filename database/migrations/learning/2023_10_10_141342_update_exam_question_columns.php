<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateExamQuestionColumns extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('exam_question_answers', function (Blueprint $table) {
            $table->double('score', 15, 8)->nullable()->change();  // Assuming precision of 8 and a scale of 2
        });

        Schema::table('exam_questions', function (Blueprint $table) {
            $table->double('point', 15, 8)->change();  // Assuming precision of 8 and a scale of 2
        });

        Schema::table('exam_student_answers', function (Blueprint $table) {
            $table->double('score', 15, 8)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exam_question_answers', function (Blueprint $table) {
            $table->unsignedInteger('score')->nullable()->change();
        });

        Schema::table('exam_questions', function (Blueprint $table) {
            $table->unsignedInteger('point')->change();
        });

        Schema::table('exam_student_answers', function (Blueprint $table) {
            $table->float('score', 8, 2)->nullable()->change();
        });
    }
};
