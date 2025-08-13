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
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->tinyInteger('transcode_status')->default(1);
            $table->double('duration', 15, 8)->default(0);
            $table->string('m3u8_url')->nullable();
            $table->json('encoded_urls')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->tinyInteger('type')->default(1);
            $table->dropColumn([
                'transcode_status',
                'duration',
                'm3u8_url',
                'encoded_urls',
            ]);
        });
    }
};
