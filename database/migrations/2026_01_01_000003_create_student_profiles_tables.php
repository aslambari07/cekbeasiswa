<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->date('date_of_birth')->nullable();
            $table->foreignId('education_level_id')->nullable()->constrained('education_levels')->nullOnDelete();
            $table->string('institution_name')->nullable();
            $table->string('major')->nullable();
            $table->decimal('gpa', 5, 2)->nullable();
            $table->decimal('gpa_scale', 5, 2)->default(4.00);
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->string('province', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->enum('financial_status', ['kurang_mampu', 'menengah', 'mampu'])->nullable();
            $table->boolean('is_underprivileged')->default(false);
            $table->boolean('is_remote_area')->default(false);
            $table->boolean('has_achievements')->default(false);
            $table->text('bio')->nullable();
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->timestamps();

            $table->index(['education_level_id', 'province']);
        });

        Schema::create('student_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('title');
            $table->enum('level', ['sekolah', 'regional', 'nasional', 'internasional'])->default('nasional');
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('organizer')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('student_interests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('interest', 100);
            $table->timestamps();
        });

        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('document_type', [
                'ktp_identitas',
                'transkrip',
                'sertifikat',
                'cv',
                'surat_rekomendasi',
                'esai',
                'lainnya',
            ])->default('lainnya');
            $table->string('title');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'document_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_documents');
        Schema::dropIfExists('student_interests');
        Schema::dropIfExists('student_achievements');
        Schema::dropIfExists('student_profiles');
    }
};
