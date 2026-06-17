<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('menus')->nullOnDelete();
            $table->string('name');
            $table->string('module')->unique();
            $table->string('slug')->unique();
            $table->string('type', 20)->default('menu');
            $table->string('icon')->nullable();
            $table->string('url')->nullable();
            $table->string('location', 20)->default('sidebar');
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['parent_id', 'is_active']);
            $table->index(['location', 'is_active']);
            $table->index('module');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
