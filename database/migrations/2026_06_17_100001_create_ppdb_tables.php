<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedSmallInteger('quota')->default(0);
            $table->string('status', 20)->default('draft');
            $table->timestamps();

            $table->index(['school_id', 'academic_year_id']);
        });

        Schema::create('prospective_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_period_id')->constrained('admission_periods')->cascadeOnDelete();
            $table->string('registration_number', 30)->unique();
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->string('birth_place')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('origin_school')->nullable();
            $table->string('nisn', 20)->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone', 20)->nullable();
            $table->string('expertise_program_choice')->nullable();
            $table->string('status', 20)->default('registered');
            $table->timestamps();

            $table->index(['admission_period_id', 'status']);
        });

        Schema::create('admission_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospective_student_id')->constrained('prospective_students')->cascadeOnDelete();
            $table->string('document_type');
            $table->string('file_path');
            $table->string('status', 20)->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('prospective_student_id');
        });

        Schema::create('admission_selections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospective_student_id')->constrained('prospective_students')->cascadeOnDelete();
            $table->string('selection_type');
            $table->decimal('score', 8, 2)->nullable();
            $table->string('result', 20)->nullable();
            $table->text('notes')->nullable();
            $table->date('selection_date');
            $table->timestamps();

            $table->index('prospective_student_id');
        });

        Schema::create('admission_announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_period_id')->constrained('admission_periods')->cascadeOnDelete();
            $table->string('title');
            $table->text('content');
            $table->string('type', 20)->default('general');
            $table->dateTime('publish_at')->nullable();
            $table->timestamps();

            $table->index('admission_period_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_announcements');
        Schema::dropIfExists('admission_selections');
        Schema::dropIfExists('admission_documents');
        Schema::dropIfExists('prospective_students');
        Schema::dropIfExists('admission_periods');
    }
};
