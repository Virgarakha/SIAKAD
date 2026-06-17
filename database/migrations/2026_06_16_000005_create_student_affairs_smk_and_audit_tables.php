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
        Schema::create('counseling_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('counselor_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->date('recorded_on');
            $table->string('category', 50)->nullable();
            $table->string('confidentiality', 30)->default('restricted');
            $table->text('summary');
            $table->text('follow_up')->nullable();
            $table->string('attachment_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_id', 'recorded_on']);
            $table->index(['student_id', 'recorded_on']);
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('title');
            $table->string('level', 50)->nullable();
            $table->string('rank', 50)->nullable();
            $table->string('organizer')->nullable();
            $table->date('achieved_on')->nullable();
            $table->text('description')->nullable();
            $table->string('certificate_path')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'semester_id']);
            $table->index(['student_id', 'achieved_on']);
        });

        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('occurred_on');
            $table->string('category', 50)->nullable();
            $table->string('severity', 30)->default('low');
            $table->unsignedSmallInteger('points')->default(0);
            $table->text('description');
            $table->text('follow_up')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_id', 'semester_id']);
            $table->index(['student_id', 'occurred_on']);
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('audience', 50)->default('all');
            $table->foreignId('study_group_id')->nullable()->constrained('study_groups')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('status', 30)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_id', 'audience', 'status']);
            $table->index(['published_at', 'expires_at']);
        });

        Schema::create('industry_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name');
            $table->string('business_field')->nullable();
            $table->text('address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'name']);
            $table->index(['school_id', 'is_active']);
        });

        Schema::create('internship_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status', 30)->default('planned');
            $table->timestamps();

            $table->index(['school_id', 'status']);
        });

        Schema::create('internship_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('internship_period_id')->constrained('internship_periods')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('industry_partner_id')->constrained('industry_partners')->restrictOnDelete();
            $table->foreignId('school_mentor_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->string('industry_mentor_name')->nullable();
            $table->string('industry_mentor_phone', 30)->nullable();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->string('status', 30)->default('planned');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['internship_period_id', 'student_id']);
            $table->index(['industry_partner_id', 'status']);
            $table->index(['school_mentor_teacher_id', 'status']);
        });

        Schema::create('internship_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_placement_id')->constrained('internship_placements')->cascadeOnDelete();
            $table->date('journal_date');
            $table->text('activity');
            $table->text('learning_outcome')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status', 30)->default('submitted');
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_note')->nullable();
            $table->timestamps();

            $table->unique(['internship_placement_id', 'journal_date']);
            $table->index(['journal_date', 'status']);
        });

        Schema::create('internship_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_placement_id')->constrained('internship_placements')->cascadeOnDelete();
            $table->string('assessor_type', 30)->default('school');
            $table->string('component', 100);
            $table->decimal('score', 5, 2)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['internship_placement_id', 'assessor_type', 'component'], 'internship_assessments_unique');
        });

        Schema::create('competencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('concentration_id')->nullable()->constrained('concentrations')->nullOnDelete();
            $table->string('code', 50);
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['school_id', 'code']);
            $table->index(['school_id', 'is_active']);
        });

        Schema::create('competency_elements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competency_id')->constrained('competencies')->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['competency_id', 'code']);
        });

        Schema::create('student_competencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('competency_id')->constrained('competencies')->cascadeOnDelete();
            $table->foreignId('competency_element_id')->nullable()->constrained('competency_elements')->cascadeOnDelete();
            $table->string('status', 30)->default('in_progress');
            $table->decimal('score', 5, 2)->nullable();
            $table->date('assessed_on')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('assessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'competency_id', 'competency_element_id'], 'student_competencies_unique');
            $table->index(['student_id', 'status']);
        });

        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('competency_id')->nullable()->constrained('competencies')->nullOnDelete();
            $table->string('name');
            $table->string('certificate_number')->nullable();
            $table->string('issuer')->nullable();
            $table->date('issued_on')->nullable();
            $table->date('expires_on')->nullable();
            $table->string('certificate_path')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'issued_on']);
            $table->index(['student_id', 'issued_on']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'action']);
            $table->index(['entity_type', 'entity_id']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('certifications');
        Schema::dropIfExists('student_competencies');
        Schema::dropIfExists('competency_elements');
        Schema::dropIfExists('competencies');
        Schema::dropIfExists('internship_assessments');
        Schema::dropIfExists('internship_journals');
        Schema::dropIfExists('internship_placements');
        Schema::dropIfExists('internship_periods');
        Schema::dropIfExists('industry_partners');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('violations');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('counseling_records');
    }
};
