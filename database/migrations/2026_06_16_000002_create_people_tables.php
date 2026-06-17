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
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('relationship', 30)->nullable();
            $table->string('national_id_number', 40)->nullable();
            $table->string('occupation')->nullable();
            $table->string('education')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'name']);
            $table->index(['school_id', 'phone']);
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('employee_number', 50)->nullable();
            $table->string('nuptk', 50)->nullable();
            $table->string('name');
            $table->string('gender', 20)->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 30)->nullable();
            $table->string('employment_status', 50)->nullable();
            $table->string('expertise')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->unique(['school_id', 'employee_number']);
            $table->unique(['school_id', 'nuptk']);
            $table->index(['school_id', 'name']);
            $table->index(['school_id', 'status']);
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('employee_number', 50)->nullable();
            $table->string('name');
            $table->string('gender', 20)->nullable();
            $table->string('position')->nullable();
            $table->string('unit')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();

            $table->unique(['school_id', 'employee_number']);
            $table->index(['school_id', 'name']);
            $table->index(['school_id', 'status']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nis', 50);
            $table->string('nisn', 50)->nullable();
            $table->string('name');
            $table->string('gender', 20)->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->date('entry_date')->nullable();
            $table->string('entry_year', 20)->nullable();
            $table->string('previous_school')->nullable();
            $table->string('status', 30)->default('active');
            $table->date('status_changed_on')->nullable();
            $table->text('status_note')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'nis']);
            $table->unique(['school_id', 'nisn']);
            $table->index(['school_id', 'name']);
            $table->index(['school_id', 'status']);
            $table->index(['school_id', 'entry_year']);
        });

        Schema::create('student_guardian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('guardian_id')->constrained('guardians')->cascadeOnDelete();
            $table->string('relationship', 30);
            $table->boolean('is_primary')->default(false);
            $table->boolean('can_access_portal')->default(true);
            $table->timestamps();

            $table->unique(['student_id', 'guardian_id']);
            $table->index(['guardian_id', 'can_access_portal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_guardian');
        Schema::dropIfExists('students');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('guardians');
    }
};
