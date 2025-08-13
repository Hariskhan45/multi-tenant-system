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
        Schema::create('professions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
            $table->timestamp('date_deleted')->nullable();
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->string('district')->nullable();
            $table->string('subdistrict')->nullable();
            $table->string('unified_id')->nullable();
            $table->foreignId('profession_id')->nullable()->constrained()->onDelete('set null');
            $table->string('workplace')->nullable();

            $table->string('neighborhood')->nullable()->change();
            $table->string('locality')->nullable()->change();
            $table->string('alley')->nullable()->change();
            $table->string('house')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'district',
                'subdistrict',
                'unified_id',
                'profession_id',
                'workplace',
            ]);

            $table->string('neighborhood')->nullable(false)->change();
            $table->string('locality')->nullable(false)->change();
            $table->string('alley')->nullable(false)->change();
            $table->string('house')->nullable(false)->change();
        });

        Schema::dropIfExists('professions');
    }
};
