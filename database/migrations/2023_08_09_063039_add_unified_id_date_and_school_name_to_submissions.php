<?php

use App\Models\Registration\School;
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
        $school = School::find(1);

        if ($school) {
            $school->forceDelete();
        }

        Schema::table('submissions', function (Blueprint $table) {
            $table->string('school_name')->nullable();
            $table->date('unified_id_date')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('school_name');
            $table->dropColumn('unified_id_date');
        });
    }
};
