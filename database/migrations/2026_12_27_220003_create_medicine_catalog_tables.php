<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('icon', 60)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_active', 'display_order']);
        });

        Schema::create('medicine_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('medicine_categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
        });

        Schema::create('manufacturers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name', 60)->nullable();
            $table->string('country', 80)->default('India');
            $table->string('website')->nullable();
            $table->string('contact_email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index('is_active');
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturer_id')->nullable()->constrained('manufacturers')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['manufacturer_id', 'is_active']);
        });

        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('medicine_categories')->restrictOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('medicine_subcategories')->nullOnDelete();
            $table->foreignId('manufacturer_id')->constrained('manufacturers')->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
            $table->string('product_code', 80)->unique();
            $table->string('barcode', 100)->nullable()->index();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('generic_name');
            $table->string('strength', 120)->nullable();
            $table->string('dosage_form', 80)->nullable();
            $table->string('packaging_unit', 80);
            $table->string('image_path')->nullable();
            $table->text('description')->nullable();
            $table->text('composition')->nullable();
            $table->string('storage_instructions')->nullable();
            $table->boolean('prescription_required')->default(false);
            $table->boolean('is_publicly_visible')->default(true);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_quantity_publicly')->default(true);
            $table->boolean('show_mrp_publicly')->default(true);
            $table->boolean('show_selling_price_publicly')->default(true);
            $table->boolean('show_ptc_publicly')->default(true);
            $table->boolean('show_ptr_publicly')->default(false);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index('name');
            $table->index('generic_name');
            $table->index(['is_published', 'is_publicly_visible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('manufacturers');
        Schema::dropIfExists('medicine_subcategories');
        Schema::dropIfExists('medicine_categories');
    }
};
