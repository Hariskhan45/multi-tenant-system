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
        Schema::table('admins', function (Blueprint $table) {
            $table->string('mfa_secret')->nullable();   // To store the MFA secret key
            $table->boolean('mfa_enabled')->default(false); // To check if admin has MFA enabled
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('mfa_secret');
            $table->dropColumn('mfa_enabled');
        });
    }
};
