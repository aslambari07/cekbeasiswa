<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('scholarship_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->enum('funding_type', ['full_funded', 'partial'])->default('full_funded');
            $table->string('icon', 80)->default('lucide:graduation-cap');
            $table->date('opening_date')->nullable();
            $table->date('deadline');
            $table->string('registration_url')->nullable();
            $table->enum('status', ['draft', 'submitted', 'under_review', 'approved', 'rejected', 'published'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'deadline']);
            $table->index(['funding_type', 'is_featured']);
        });

        Schema::create('scholarship_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->unique()->constrained('scholarships')->cascadeOnDelete();
            $table->decimal('min_gpa', 5, 2)->nullable();
            $table->text('eligible_majors')->nullable();
            $table->text('eligible_provinces')->nullable();
            $table->enum('financial_requirement', ['any', 'kurang_mampu', 'berprestasi', 'daerah_terpencil'])->default('any');
            $table->unsignedTinyInteger('max_age')->nullable();
            $table->text('other_requirements')->nullable();
            $table->timestamps();
        });

        Schema::create('scholarship_education_level', function (Blueprint $table) {
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->foreignId('education_level_id')->constrained('education_levels')->cascadeOnDelete();
            $table->primary(['scholarship_id', 'education_level_id']);
        });

        Schema::create('scholarship_benefits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->string('title');
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('scholarship_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->string('document_name');
            $table->boolean('is_required')->default(true);
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('scholarship_timelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->string('phase_name');
            $table->date('phase_date')->nullable();
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('scholarship_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 40)->nullable();
            $table->string('to_status', 40);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarship_status_histories');
        Schema::dropIfExists('scholarship_timelines');
        Schema::dropIfExists('scholarship_documents');
        Schema::dropIfExists('scholarship_benefits');
        Schema::dropIfExists('scholarship_education_level');
        Schema::dropIfExists('scholarship_requirements');
        Schema::dropIfExists('scholarships');
    }
};
