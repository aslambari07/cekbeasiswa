<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eligibility_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->unsignedTinyInteger('match_percentage')->default(0);
            $table->boolean('is_eligible')->default(false);
            $table->json('criteria_passed')->nullable();
            $table->json('criteria_failed')->nullable();
            $table->json('missing_info')->nullable();
            $table->json('improvement_suggestions')->nullable();
            $table->timestamp('checked_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'scholarship_id']);
            $table->index(['user_id', 'match_percentage']);
        });

        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scholarship_id')->constrained('scholarships')->cascadeOnDelete();
            $table->enum('status', [
                'saved',
                'preparing_documents',
                'ready_to_apply',
                'applied',
                'under_review',
                'interview',
                'accepted',
                'rejected',
                'withdrawn',
            ])->default('saved');
            $table->text('notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('reminder_email')->default(true);
            $table->unsignedTinyInteger('reminder_days_before')->default(7);
            $table->timestamp('last_reminded_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'scholarship_id']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bookmark_id')->constrained('bookmarks')->cascadeOnDelete();
            $table->foreignId('scholarship_document_id')->constrained('scholarship_documents')->cascadeOnDelete();
            $table->foreignId('student_document_id')->nullable()->constrained('student_documents')->nullOnDelete();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->unique(['bookmark_id', 'scholarship_document_id'], 'app_doc_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('bookmarks');
        Schema::dropIfExists('eligibility_checks');
    }
};
