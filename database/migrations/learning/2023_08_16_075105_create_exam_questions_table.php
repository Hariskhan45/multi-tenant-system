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
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('type');
            $table->text('question');
            $table->json('options')->nullable();
            $table->string('image_path')->nullable();
            $table->string('attachment_path')->nullable();
            $table->text('correct_answer')->nullable();
            $table->boolean('require_solution')->default(false);
            $table->unsignedInteger('point');
            $table->unsignedBigInteger('exam_id');
            $table->timestamp('date_created');
            $table->timestamp('date_updated');
            $table->timestamp('date_deleted')->nullable();

            // Foreign key constraint
            $table->foreign('exam_id')
                  ->references('id')
                  ->on('exams')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_questions');
    }
};
