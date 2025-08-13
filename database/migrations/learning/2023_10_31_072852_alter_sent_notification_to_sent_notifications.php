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
        Schema::table('sent_notifications', function (Blueprint $table) {
            Schema::rename('sent_notification', 'sent_notifications');

            Schema::table('sent_notifications', function (Blueprint $table) {
                $table->string('notification_id');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sent_notifications', function (Blueprint $table) {
            Schema::table('sent_notifications', function (Blueprint $table) {
                $table->dropColumn('notification_id');
            });

            Schema::rename('sent_notifications', 'sent_notification');
        });
    }
};
