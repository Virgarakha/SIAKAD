<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type', 30);
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['school_id', 'type']);
        });

        Schema::create('payment_obligations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('payment_category_id')->constrained('payment_categories')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('status', 20)->default('unpaid');
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['school_id', 'academic_year_id']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_obligation_id')->constrained('payment_obligations')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('payment_method', 30)->default('cash');
            $table->string('reference_number', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('payment_obligation_id');
        });

        Schema::create('bos_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('category')->nullable();
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->date('transaction_date');
            $table->string('reference_number', 50)->nullable();
            $table->timestamps();

            $table->index(['school_id', 'academic_year_id', 'type']);
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('code', 30)->unique();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->string('condition', 20)->default('good');
            $table->string('location')->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();
            $table->timestamps();

            $table->index(['school_id', 'category']);
        });

        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->text('description');
            $table->decimal('cost', 12, 2)->default(0);
            $table->date('maintenance_date');
            $table->string('technician')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index('inventory_item_id');
        });

        Schema::create('facility_borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->cascadeOnDelete();
            $table->foreignId('borrower_id')->constrained('users')->cascadeOnDelete();
            $table->date('borrow_date');
            $table->date('due_date');
            $table->date('return_date')->nullable();
            $table->string('status', 20)->default('borrowed');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['inventory_item_id', 'status']);
            $table->index('borrower_id');
        });

        Schema::create('school_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('event_type', 30)->default('general');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'event_type']);
            $table->index('semester_id');
        });

        Schema::create('teacher_duty_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->date('duty_date');
            $table->string('shift', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'teacher_id', 'duty_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_duty_schedules');
        Schema::dropIfExists('school_events');
        Schema::dropIfExists('facility_borrowings');
        Schema::dropIfExists('maintenance_records');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('bos_transactions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_obligations');
        Schema::dropIfExists('payment_categories');
    }
};
