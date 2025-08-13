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
        Schema::create('students', function (Blueprint $table) {
            $table->uuid('user_id')->primary();
            $table->string('name');
            $table->unsignedTinyInteger('gender')->default(0);
            $table->uuid('submission_id')->nullable(); // Making it nullable, adjust if it should always have a value.
            $table->unsignedBigInteger('directorate_id');
            $table->tinyInteger('type')->notnull();
            $table->timestamp('date_created');
            $table->timestamp('date_updated');
            $table->timestamp('date_deleted')->nullable();


            // Assuming a foreign key constraint linking to a 'directorates' table.
            // If you do not want this constraint, or if you want to add constraints for other foreign keys, modify accordingly.
            $table->foreign('directorate_id')
                  ->references('id')
                  ->on('directorates')
                  ->onDelete('set null'); // This will delete student entries if the related directorate is deleted. Adjust if necessary.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
