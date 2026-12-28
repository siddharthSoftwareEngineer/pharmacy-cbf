<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulatory_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('requirement_name');
            $table->string('category', 80)->default('UP FSDA Disclosure');
            $table->text('description')->nullable();
            $table->string('applicability', 40)->default('mandatory');
            $table->string('official_reference_url')->nullable();
            $table->date('effective_date')->nullable();
            $table->unsignedSmallInteger('update_frequency_days')->default(7);
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'display_order']);
        });

        Schema::create('compliance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regulatory_requirement_id')->unique()->constrained('regulatory_requirements')->cascadeOnDelete();
            $table->string('verification_status', 40)->default('incomplete');
            $table->string('auto_detected_status', 40)->nullable();
            $table->text('notes')->nullable();
            $table->string('evidence_url')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('next_review_due_at')->nullable();
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text', 100)->nullable();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text', 80)->nullable();
            $table->string('button_url')->nullable();
            $table->string('secondary_button_text', 80)->nullable();
            $table->string('secondary_button_url')->nullable();
            $table->string('desktop_image_path')->nullable();
            $table->string('mobile_image_path')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'display_order']);
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon', 60)->default('stethoscope');
            $table->string('image_path')->nullable();
            $table->text('short_description');
            $table->longText('detailed_description')->nullable();
            $table->boolean('enquiry_enabled')->default(true);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'display_order']);
        });

        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_category_id')->constrained('gallery_categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('caption')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('image_path');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['gallery_category_id', 'is_published', 'display_order'], 'galleries_cat_pub_order_idx');
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category', 100)->default('General');
            $table->string('question');
            $table->longText('answer');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'category', 'display_order']);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('page_type', 50)->default('custom');
            $table->string('subtitle')->nullable();
            $table->longText('content');
            $table->string('featured_image_path')->nullable();
            $table->boolean('is_system_page')->default(false);
            $table->boolean('is_published')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image_path')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['page_type', 'is_published']);
        });

        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->string('location', 40)->default('header');
            $table->foreignId('parent_id')->nullable()->constrained('navigation_menus')->cascadeOnDelete();
            $table->string('label', 100);
            $table->string('url')->nullable();
            $table->string('route_name', 120)->nullable();
            $table->string('target', 20)->default('_self');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['location', 'is_active', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_menus');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('gallery_categories');
        Schema::dropIfExists('services');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('compliance_records');
        Schema::dropIfExists('regulatory_requirements');
    }
};
