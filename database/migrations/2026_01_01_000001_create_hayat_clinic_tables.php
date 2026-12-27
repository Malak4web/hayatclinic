<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['super_admin', 'clinic_manager', 'reception'])->default('clinic_manager');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('admin_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('device_name')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('address_ar');
            $table->string('address_en');
            $table->string('phone', 30);
            $table->string('whatsapp', 30);
            $table->string('working_hours_ar');
            $table->string('working_hours_en');
            $table->string('map_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('specialty_ar');
            $table->string('specialty_en');
            $table->text('bio_ar');
            $table->text('bio_en');
            $table->string('credentials')->nullable();
            $table->unsignedTinyInteger('experience_years')->default(10);
            $table->string('avatar_url')->nullable();
            $table->foreignId('primary_branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 50)->default('cosmetic');
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('short_desc_ar', 500);
            $table->string('short_desc_en', 500);
            $table->text('full_desc_ar');
            $table->text('full_desc_en');
            $table->string('duration_ar', 100);
            $table->string('duration_en', 100);
            $table->string('visits_ar', 100);
            $table->string('visits_en', 100);
            $table->unsignedInteger('starting_price_egp')->nullable();
            $table->string('image_url')->nullable();
            $table->json('steps_ar')->nullable();
            $table->json('steps_en')->nullable();
            $table->json('faqs_ar')->nullable();
            $table->json('faqs_en')->nullable();
            $table->foreignId('lead_doctor_id')->nullable()->constrained('doctors')->nullOnDelete();
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('badge_ar')->nullable();
            $table->string('badge_en')->nullable();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('subtitle_ar');
            $table->string('subtitle_en');
            $table->string('price_label_ar');
            $table->string('price_label_en');
            $table->unsignedInteger('starting_price_egp')->nullable();
            $table->json('features_ar');
            $table->json('features_en');
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('before_after_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('doctors')->nullOnDelete();
            $table->string('category', 50);
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('summary_ar', 500);
            $table->string('summary_en', 500);
            $table->string('duration_ar', 80);
            $table->string('duration_en', 80);
            $table->string('before_image_url');
            $table->string('after_image_url');
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('source', 50)->default('Google');
            $table->string('branch_name_ar')->nullable();
            $table->string('branch_name_en')->nullable();
            $table->text('comment_ar');
            $table->text('comment_en');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 24)->unique();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('doctors')->nullOnDelete();
            $table->string('patient_name');
            $table->string('patient_phone', 30);
            $table->string('patient_email')->nullable();
            $table->date('appointment_date');
            $table->string('time_slot', 20);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'appointment_date', 'time_slot']);
        });

        Schema::create('online_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 24)->unique();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('patient_name');
            $table->string('patient_phone', 30);
            $table->string('concern_type', 100);
            $table->text('patient_notes')->nullable();
            $table->string('xray_image_path')->nullable();
            $table->enum('status', ['new', 'under_review', 'plan_ready', 'booked'])->default('new');
            $table->text('doctor_plan_notes')->nullable();
            $table->string('estimated_cost_range')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_consultations');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('before_after_cases');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('services');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('admin_tokens');
        Schema::dropIfExists('users');
    }
};
