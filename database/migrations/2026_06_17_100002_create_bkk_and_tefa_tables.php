<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bkk_partner_companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name');
            $table->string('industry_type')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('pic_phone', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('school_id');
        });

        Schema::create('bkk_job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_company_id')->constrained('bkk_partner_companies')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('position');
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->unsignedSmallInteger('quota')->default(1);
            $table->string('salary_range')->nullable();
            $table->date('posted_date');
            $table->date('deadline');
            $table->string('status', 20)->default('open');
            $table->timestamps();

            $table->index(['partner_company_id', 'status']);
        });

        Schema::create('bkk_alumni_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('partner_company_id')->nullable()->constrained('bkk_partner_companies')->nullOnDelete();
            $table->string('placement_type');
            $table->string('position')->nullable();
            $table->string('company_name')->nullable();
            $table->decimal('salary', 12, 2)->nullable();
            $table->date('start_date');
            $table->string('status', 20)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'status']);
        });

        Schema::create('tefa_production_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('expertise_program_id')->nullable()->constrained('expertise_programs')->nullOnDelete();
            $table->string('manager_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('school_id');
        });

        Schema::create('tefa_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_unit_id')->constrained('tefa_production_units')->cascadeOnDelete();
            $table->string('order_number', 30)->unique();
            $table->string('customer_name');
            $table->string('customer_phone', 20)->nullable();
            $table->text('description')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->date('order_date');
            $table->date('due_date');
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['production_unit_id', 'status']);
        });

        Schema::create('tefa_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tefa_order_id')->constrained('tefa_orders')->cascadeOnDelete();
            $table->string('item_name');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->timestamps();

            $table->index('tefa_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tefa_order_items');
        Schema::dropIfExists('tefa_orders');
        Schema::dropIfExists('tefa_production_units');
        Schema::dropIfExists('bkk_alumni_placements');
        Schema::dropIfExists('bkk_job_vacancies');
        Schema::dropIfExists('bkk_partner_companies');
    }
};
