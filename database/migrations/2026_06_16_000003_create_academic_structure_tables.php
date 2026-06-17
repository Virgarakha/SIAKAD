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
        Schema::create('grade_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('name');
            $table->unsignedTinyInteger('sequence');
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->unique(['school_id', 'sequence']);
        });

        Schema::create('expertise_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name');
            $table->string('type', 30)->default('general');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'type', 'is_active']);
        });

        Schema::create('concentrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('expertise_program_id')->nullable()->constrained('expertise_programs')->nullOnDelete();
            $table->string('code', 30);
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'is_active']);
        });

        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name');
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'is_active']);
        });

        Schema::create('study_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->foreignId('grade_level_id')->constrained('grade_levels')->restrictOnDelete();
            $table->foreignId('expertise_program_id')->nullable()->constrained('expertise_programs')->nullOnDelete();
            $table->foreignId('concentration_id')->nullable()->constrained('concentrations')->nullOnDelete();
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained('classrooms')->nullOnDelete();
            $table->string('code', 50);
            $table->string('name');
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->unique(['school_id', 'semester_id', 'code']);
            $table->index(['school_id', 'semester_id', 'status']);
            $table->index(['homeroom_teacher_id', 'semester_id']);
        });

        Schema::create('study_group_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->foreignId('study_group_id')->constrained('study_groups')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('joined_on')->nullable();
            $table->date('left_on')->nullable();
            $table->string('status', 30)->default('active');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['semester_id', 'student_id']);
            $table->index(['study_group_id', 'status']);
            $table->index(['student_id', 'status']);
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('grade_level_id')->nullable()->constrained('grade_levels')->nullOnDelete();
            $table->foreignId('expertise_program_id')->nullable()->constrained('expertise_programs')->nullOnDelete();
            $table->foreignId('concentration_id')->nullable()->constrained('concentrations')->nullOnDelete();
            $table->string('code', 50);
            $table->string('name');
            $table->string('subject_group', 50)->nullable();
            $table->string('category', 50)->default('general');
            $table->decimal('minimum_score', 5, 2)->nullable();
            $table->unsignedTinyInteger('weekly_hours')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'category', 'is_active']);
        });

        Schema::create('teaching_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->foreignId('study_group_id')->constrained('study_groups')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->unsignedTinyInteger('weekly_hours')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->unique(['semester_id', 'study_group_id', 'subject_id', 'teacher_id'], 'teaching_assignments_unique');
            $table->index(['teacher_id', 'semester_id', 'status']);
            $table->index(['study_group_id', 'semester_id', 'status']);
        });

        Schema::create('schedule_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name', 50);
            $table->unsignedTinyInteger('sequence');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->boolean('is_break')->default(false);
            $table->timestamps();

            $table->unique(['school_id', 'sequence']);
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained('semesters')->cascadeOnDelete();
            $table->foreignId('teaching_assignment_id')->constrained('teaching_assignments')->cascadeOnDelete();
            $table->foreignId('study_group_id')->constrained('study_groups')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->restrictOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->restrictOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained('classrooms')->nullOnDelete();
            $table->foreignId('schedule_slot_id')->nullable()->constrained('schedule_slots')->nullOnDelete();
            $table->string('day_of_week', 20);
            $table->time('starts_at');
            $table->time('ends_at');
            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->index(['school_id', 'semester_id', 'day_of_week']);
            $table->index(['teacher_id', 'semester_id', 'day_of_week']);
            $table->index(['study_group_id', 'semester_id', 'day_of_week']);
            $table->index(['classroom_id', 'semester_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('schedule_slots');
        Schema::dropIfExists('teaching_assignments');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('study_group_students');
        Schema::dropIfExists('study_groups');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('concentrations');
        Schema::dropIfExists('expertise_programs');
        Schema::dropIfExists('grade_levels');
    }
};
