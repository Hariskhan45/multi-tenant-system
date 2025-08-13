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
        Schema::create('teachers', function (Blueprint $table) {
            $table->uuid('user_id')->primary();
            $table->string('name');
            $table->unsignedTinyInteger('gender')->default(0);
            $table->unsignedBigInteger('directorate_id'); // Assuming a foreign key to a 'directorates' table, otherwise adjust as necessary
            $table->timestamp('date_created');
            $table->timestamp('date_updated');
            $table->timestamp('date_deleted')->nullable();

            // Assuming a foreign key constraint linking to a 'directorates' table.
            // If you do not want this constraint, you can remove the following lines.
            $table->foreign('directorate_id')
                  ->references('id')
                  ->on('directorates')
                  ->onDelete('set null'); // This will delete teacher entries if the related directorate is deleted. Adjust as necessary.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
