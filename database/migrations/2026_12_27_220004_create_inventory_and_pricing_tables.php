<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->unique()->constrained('medicines')->cascadeOnDelete();
            $table->unsignedInteger('available_quantity')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(10);
            $table->string('stock_status', 30)->default('out_of_stock');
            $table->string('batch_number', 80)->nullable();
            $table->date('expiry_date')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_stock_updated_at')->nullable();
            $table->timestamps();

            $table->index('stock_status');
            $table->index('available_quantity');
        });

        Schema::create('medicine_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->unique()->constrained('medicines')->cascadeOnDelete();
            $table->decimal('mrp', 10, 2)->default(0);
            $table->decimal('ptr', 10, 2)->nullable();
            $table->decimal('ptc', 10, 2)->nullable();
            $table->decimal('selling_price', 10, 2)->nullable();
            $table->decimal('gst_percentage', 5, 2)->nullable();
            $table->string('pricing_notes')->nullable();
            $table->boolean('show_mrp')->default(true);
            $table->boolean('show_ptr')->default(false);
            $table->boolean('show_ptc')->default(true);
            $table->boolean('show_selling_price')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_price_updated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->integer('previous_quantity');
            $table->integer('updated_quantity');
            $table->integer('quantity_difference');
            $table->string('transaction_type', 40)->default('adjustment');
            $table->string('adjustment_reason');
            $table->text('notes')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('transacted_at');
            $table->timestamps();

            $table->index(['medicine_id', 'transacted_at']);
            $table->index('transacted_at');
        });

        Schema::create('inventory_review_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_profile_id')->constrained('pharmacy_profiles')->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at');
            $table->timestamp('next_scheduled_review_at')->nullable();
            $table->unsignedInteger('total_medicines_count')->default(0);
            $table->unsignedInteger('available_count')->default(0);
            $table->unsignedInteger('low_stock_count')->default(0);
            $table->unsignedInteger('out_of_stock_count')->default(0);
            $table->string('status', 30)->default('completed');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index('reviewed_at');
        });

        Schema::create('medicine_price_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->decimal('previous_mrp', 10, 2)->nullable();
            $table->decimal('updated_mrp', 10, 2)->nullable();
            $table->decimal('previous_ptr', 10, 2)->nullable();
            $table->decimal('updated_ptr', 10, 2)->nullable();
            $table->decimal('previous_ptc', 10, 2)->nullable();
            $table->decimal('updated_ptc', 10, 2)->nullable();
            $table->decimal('previous_selling_price', 10, 2)->nullable();
            $table->decimal('updated_selling_price', 10, 2)->nullable();
            $table->string('change_reason')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('changed_at');
            $table->timestamps();

            $table->index(['medicine_id', 'changed_at']);
        });

        Schema::create('medicine_imports', function (Blueprint $table) {
            $table->id();
            $table->string('import_type', 40)->default('medicines');
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('inserted_rows')->default(0);
            $table->unsignedInteger('updated_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);
            $table->string('status', 30)->default('pending');
            $table->json('column_mapping')->nullable();
            $table->text('summary')->nullable();
            $table->foreignId('imported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['import_type', 'status']);
        });

        Schema::create('medicine_import_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_import_id')->constrained('medicine_imports')->cascadeOnDelete();
            $table->unsignedInteger('row_number');
            $table->string('product_code', 80)->nullable();
            $table->json('raw_data')->nullable();
            $table->text('error_message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_import_errors');
        Schema::dropIfExists('medicine_imports');
        Schema::dropIfExists('medicine_price_histories');
        Schema::dropIfExists('inventory_review_logs');
        Schema::dropIfExists('inventory_transactions');
        Schema::dropIfExists('medicine_prices');
        Schema::dropIfExists('medicine_stocks');
    }
};
