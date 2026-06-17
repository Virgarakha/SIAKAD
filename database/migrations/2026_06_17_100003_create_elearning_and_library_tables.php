<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('study_group_id')->nullable()->constrained('study_groups')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['school_id', 'status']);
            $table->index(['teacher_id', 'subject_id']);
        });

        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('online_class_id')->constrained('online_classes')->cascadeOnDelete();
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('material_type', 30)->default('text');
            $table->string('file_path')->nullable();
            $table->string('video_url')->nullable();
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['online_class_id', 'is_published']);
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('online_class_id')->constrained('online_classes')->cascadeOnDelete();
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->dateTime('due_date');
            $table->decimal('max_score', 5, 2)->default(100);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['online_class_id', 'is_published']);
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->string('file_path')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['assignment_id', 'student_id']);
        });

        Schema::create('library_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('title');
            $table->string('isbn', 30)->nullable();
            $table->string('author')->nullable();
            $table->string('publisher')->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->string('category')->nullable();
            $table->string('rack_location', 20)->nullable();
            $table->unsignedSmallInteger('stock')->default(1);
            $table->unsignedSmallInteger('available')->default(1);
            $table->string('cover_path')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'category']);
        });

        Schema::create('library_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('member_number', 20)->unique();
            $table->string('member_type', 20);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['school_id', 'status']);
        });

        Schema::create('library_borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_member_id')->constrained('library_members')->cascadeOnDelete();
            $table->foreignId('library_book_id')->constrained('library_books')->cascadeOnDelete();
            $table->date('borrow_date');
            $table->date('due_date');
            $table->date('return_date')->nullable();
            $table->string('status', 20)->default('borrowed');
            $table->decimal('fine_amount', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['library_member_id', 'status']);
            $table->index('library_book_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_borrowings');
        Schema::dropIfExists('library_members');
        Schema::dropIfExists('library_books');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('learning_materials');
        Schema::dropIfExists('online_classes');
    }
};
