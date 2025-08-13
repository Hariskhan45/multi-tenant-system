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
        Schema::table('announcements', function (Blueprint $table) {
            $table->boolean('teacher_only')->default(false);
            $table->boolean('admin_only')->default(false);
            $table->uuid('teacher_id');
            $table->unsignedBigInteger('admin_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['teacher_only', 'admin_only', 'teacher_id', 'admin_id']);
        });
    }
};
