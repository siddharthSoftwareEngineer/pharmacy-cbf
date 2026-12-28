<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('pharmacy_name');
            $table->string('registered_business_name');
            $table->string('pharmacy_type', 50)->default('retail');
            $table->string('licence_holder_name');
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->unsignedSmallInteger('establishment_year')->nullable();
            $table->string('tagline', 255)->nullable();
            $table->text('short_intro')->nullable();
            $table->longText('description')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->json('achievements')->nullable();
            $table->json('facilities')->nullable();
            $table->string('address_line_1');
            $table->string('address_line_2')->nullable();
            $table->string('city', 120);
            $table->string('district', 120)->default('Lucknow');
            $table->string('state', 120)->default('Uttar Pradesh');
            $table->string('pin_code', 15);
            $table->string('country', 80)->default('India');
            $table->string('contact_number', 30);
            $table->string('alternate_contact_number', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp_number', 30)->nullable();
            $table->text('google_maps_embed_url')->nullable();
            $table->text('google_maps_link')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->json('social_links')->nullable();
            $table->timestamp('last_inventory_updated_at')->nullable();
            $table->timestamp('last_inventory_reviewed_at')->nullable();
            $table->timestamp('next_inventory_review_at')->nullable();
            $table->unsignedSmallInteger('review_frequency_days')->default(7);
            $table->timestamps();
        });

        Schema::create('drug_licences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_profile_id')->constrained('pharmacy_profiles')->cascadeOnDelete();
            $table->string('licence_type', 100);
            $table->string('form_code', 50)->nullable();
            $table->string('licence_number', 120);
            $table->string('licence_holder_name');
            $table->string('issuing_authority');
            $table->text('licensed_premises_address');
            $table->date('issue_date')->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('validity_notes')->nullable();
            $table->string('original_document_path')->nullable();
            $table->string('redacted_certificate_path')->nullable();
            $table->boolean('is_redacted_approved')->default(false);
            $table->boolean('is_mandatory_disclosure')->default(true);
            $table->boolean('is_publicly_visible')->default(true);
            $table->unsignedSmallInteger('renewal_reminder_days')->default(30);
            $table->string('status', 30)->default('active');
            $table->text('notes')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_publicly_visible', 'status']);
            $table->index('valid_until');
        });

        Schema::create('pharmacists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_profile_id')->constrained('pharmacy_profiles')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('photo_path')->nullable();
            $table->string('registration_number', 100);
            $table->string('pharmacy_council_name')->default('Uttar Pradesh Pharmacy Council');
            $table->string('qualification');
            $table->string('designation', 120)->default('Registered Pharmacist');
            $table->unsignedSmallInteger('experience_years')->default(0);
            $table->string('availability_schedule')->nullable();
            $table->date('registration_valid_until')->nullable();
            $table->string('validity_notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_publicly_visible')->default(true);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_active', 'is_publicly_visible']);
            $table->index('registration_number');
        });

        Schema::create('opening_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_profile_id')->constrained('pharmacy_profiles')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->string('day_label', 20);
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->boolean('is_24_hours')->default(false);
            $table->string('notes')->nullable();
            $table->unsignedTinyInteger('display_order')->default(0);
            $table->timestamps();

            $table->unique(['pharmacy_profile_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opening_hours');
        Schema::dropIfExists('pharmacists');
        Schema::dropIfExists('drug_licences');
        Schema::dropIfExists('pharmacy_profiles');
    }
};
