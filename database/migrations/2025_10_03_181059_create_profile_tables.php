<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('current_designation');
            $table->string('organization');
            $table->text('brief_introduction')->nullable();
            $table->text('professional_summary')->nullable();
            $table->text('work_philosophy')->nullable();
            $table->text('hobbies_interests')->nullable();
            $table->text('future_goals')->nullable();
            $table->json('contact_info')->nullable();
            $table->boolean('is_published')->default(false);
            $table->string('profile_slug')->unique()->nullable();
            $table->timestamps();
        });

        Schema::create('profile_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['signature', 'shoulder_photo', 'individual', 'portfolio']);
            $table->string('category');
            $table->string('file_path');
            $table->string('file_name');
            $table->integer('file_size');
            $table->string('mime_type');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            
            $table->index(['profile_id', 'type']);
        });

        Schema::create('core_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->onDelete('cascade');
            $table->string('skill_name');
            $table->string('skill_type')->default('technical');
            $table->string('proficiency_level')->nullable();
            $table->integer('years_of_experience')->nullable();
            $table->boolean('is_certified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('certification_name')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('professional_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->onDelete('cascade');
            $table->string('job_title');
            $table->string('company');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('responsibilities');
            $table->text('achievements')->nullable();
            $table->integer('team_size')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('education_qualifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->onDelete('cascade');
            $table->string('degree');
            $table->string('institution');
            $table->string('field_of_study')->nullable();
            $table->year('graduation_year')->nullable();
            $table->decimal('gpa', 3, 2)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_certification')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('type');
            $table->string('issuing_organization')->nullable();
            $table->date('date_received');
            $table->text('description');
            $table->string('link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('education_qualifications');
        Schema::dropIfExists('professional_experiences');
        Schema::dropIfExists('core_skills');
        Schema::dropIfExists('profile_photos');
        Schema::dropIfExists('profiles');
    }
};