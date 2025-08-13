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
        Schema::table('schools', function (Blueprint $table) {
            $table->tinyInteger('gender')->nullable();
            $table->tinyInteger('type')->nullable();
            $table->tinyInteger('level')->nullable();
            $table->string('district')->nullable();
            $table->string('subdistrict')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('gender');
            $table->dropColumn('type');
            $table->dropColumn('district');
            $table->dropColumn('subdistrict');
            $table->dropColumn('level');
        });
    }
};
