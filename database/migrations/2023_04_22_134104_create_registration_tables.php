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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('phone')->unique();
            $table->string('password_hash');
            $table->boolean('verified')->default(true);
            $table->string('refresh_token')->nullable();
            $table->string('access_token')->nullable();
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
        });

        Schema::create('otps', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->unique();
            $table->string('code');
            $table->tinyInteger('attempts')->default(0);
            $table->tinyInteger('type')->notnull();
            $table->timestamp('expires_at');
        });

        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->foreignId('directorate_id')->constrained('directorates')->onDelete('cascade');
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
            $table->timestamp('date_deleted')->nullable();
        });

        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->tinyInteger('level');
            $table->tinyInteger('order')->default(0);
            $table->tinyInteger('allowed_types')->default(0);
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
            $table->timestamp('date_deleted')->nullable();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('submission_type')->default(1);
            $table->foreignId('stage_id')->constrained('stages')->onDelete('cascade');
            $table->float('price');
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
            $table->timestamp('date_deleted')->nullable();
        });

        Schema::create('submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->tinyInteger('status')->notnull();
            $table->tinyInteger('type')->notnull();
            $table->string('code')->unique();
            $table->string('first_name')->notnull();
            $table->string('second_name')->notnull();
            $table->string('third_name')->notnull();
            $table->string('last_name')->notnull();
            $table->date('birth_date')->notnull();
            $table->string('mother_first_name')->notnull();
            $table->string('mother_second_name')->notnull();
            $table->string('mother_third_name')->notnull();
            $table->string('neighborhood')->notnull();
            $table->string('locality')->notnull();
            $table->string('alley')->notnull();
            $table->string('house')->notnull();
            $table->integer('failure_years')->notnull()->default(0);
            $table->integer('leave_years')->notnull()->default(0);
            $table->json('document_list')->nullable();
            $table->string('identity_front')->nullable();
            $table->string('identity_back')->nullable();
            $table->string('residence_front')->nullable();
            $table->string('residence_back')->nullable();
            $table->string('last_edu_doc')->nullable();
            $table->string('photo')->nullable();
            $table->text('notes')->nullable();
            $table->foreignUuid('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('directorate_id')->constrained()->onDelete('cascade');
            $table->foreignId('stage_id')->constrained()->onDelete('cascade');
            $table->foreignId('school_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
        });

        Schema::create('histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->tinyInteger('status')->notnull();
            $table->string('comment')->nullable();
            $table->timestamp('changed_at')->nullable();
            $table->foreignId('admin_id')->nullable();
            $table->foreignUuid('submission_id')->constrained()->onDelete('cascade');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('transaction_id')->nullable();
            $table->tinyInteger('status')->notnull();
            $table->tinyInteger('method')->notnull();
            $table->float('price');
            $table->foreignUuid('submission_id')->constrained()->onDelete('cascade');
            $table->timestamp('date_created')->nullable();
            $table->timestamp('date_updated')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('histories');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('stages');
        Schema::dropIfExists('schools');
        Schema::dropIfExists('otps');
        Schema::dropIfExists('users');
    }
};
