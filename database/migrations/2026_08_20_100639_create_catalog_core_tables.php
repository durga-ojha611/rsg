<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('banner')->nullable();
            $t->string('shopify_handle')->nullable()->unique();
            $t->string('seo_title')->nullable();
            $t->text('seo_description')->nullable();
            $t->text('seo_keywords')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['parent_id', 'is_active', 'sort_order']);
        });
        Schema::create('brands', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('logo')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('collections', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('banner')->nullable();
            $t->string('shopify_handle')->nullable()->unique();
            $t->string('seo_title')->nullable();
            $t->text('seo_description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('tags', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('sku')->nullable()->unique();
            $t->longText('description')->nullable();
            $t->text('short_description')->nullable();
            $t->decimal('price', 12, 2)->default(0);
            $t->decimal('compare_price', 12, 2)->nullable();
            $t->decimal('cost_price', 12, 2)->nullable();
            $t->string('barcode')->nullable()->index();
            $t->string('status')->default('draft')->index();
            $t->boolean('featured')->default(false)->index();
            $t->boolean('inventory_tracking')->default(true);
            $t->unsignedInteger('stock_quantity')->default(0);
            $t->unsignedInteger('reserved_quantity')->default(0);
            $t->unsignedInteger('sold_quantity')->default(0);
            $t->unsignedInteger('low_stock_threshold')->default(5);
            $t->string('stock_status')->default('in_stock')->index();
            $t->string('shopify_handle')->nullable()->unique();
            $t->string('shopify_product_id')->nullable()->unique();
            $t->string('shopify_product_category')->nullable();
            $t->string('seo_title')->nullable();
            $t->text('seo_description')->nullable();
            $t->text('seo_keywords')->nullable();
            $t->string('canonical_url')->nullable();
            $t->json('metadata')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['category_id', 'status', 'published_at']);
            $t->index(['brand_id', 'status']);
        });
        Schema::create('collection_product', function (Blueprint $t) {
            $t->foreignId('collection_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('sort_order')->default(0);
            $t->primary(['collection_id', 'product_id']);
        });
        Schema::create('product_tag', function (Blueprint $t) {
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $t->primary(['product_id', 'tag_id']);
        });
        Schema::create('product_attributes', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('type')->default('select');
            $t->string('display_type')->default('button');
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('attribute_values', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_attribute_id')->constrained()->cascadeOnDelete();
            $t->string('value');
            $t->string('slug');
            $t->string('swatch_type')->nullable();
            $t->string('swatch_value')->nullable();
            $t->string('image')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->unique(['product_attribute_id', 'slug']);
        });
        Schema::create('product_attribute_value', function (Blueprint $t) {
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('attribute_value_id')->constrained()->cascadeOnDelete();
            $t->primary(['product_id', 'attribute_value_id']);
        });
        Schema::create('product_variants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('sku')->nullable()->unique();
            $t->string('combination_key')->nullable();
            $t->decimal('price', 12, 2);
            $t->decimal('compare_price', 12, 2)->nullable();
            $t->decimal('cost_price', 12, 2)->nullable();
            $t->unsignedInteger('stock_quantity')->default(0);
            $t->unsignedInteger('reserved_quantity')->default(0);
            $t->unsignedInteger('sold_quantity')->default(0);
            $t->string('stock_status')->default('in_stock')->index();
            $t->string('barcode')->nullable()->index();
            $t->decimal('weight', 10, 3)->nullable();
            $t->string('weight_unit', 8)->default('g');
            $t->string('image')->nullable();
            $t->string('status')->default('active')->index();
            $t->string('shopify_variant_id')->nullable()->unique();
            $t->json('metadata')->nullable();
            $t->timestamps();
            $t->unique(['product_id', 'combination_key']);
            $t->index(['product_id', 'status', 'stock_status']);
        });
        Schema::create('variant_attribute_value', function (Blueprint $t) {
            $t->foreignId('product_variant_id')->constrained()->cascadeOnDelete();
            $t->foreignId('attribute_value_id')->constrained()->cascadeOnDelete();
            $t->primary(['product_variant_id', 'attribute_value_id']);
        });
        Schema::create('product_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $t->string('path');
            $t->string('source_url')->nullable();
            $t->string('alt_text')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_primary')->default(false);
            $t->timestamps();
            $t->unique(['product_id', 'source_url']);
            $t->index(['product_id', 'is_primary', 'sort_order']);
        });
        Schema::create('shopify_imports', function (Blueprint $t) {
            $t->id();
            $t->string('filename');
            $t->string('checksum', 64)->index();
            $t->string('status')->default('pending')->index();
            $t->unsignedInteger('total_rows')->default(0);
            $t->unsignedInteger('processed_rows')->default(0);
            $t->unsignedInteger('successful_rows')->default(0);
            $t->unsignedInteger('failed_rows')->default(0);
            $t->unsignedInteger('skipped_rows')->default(0);
            $t->timestamp('started_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
        });
        Schema::create('shopify_import_errors', function (Blueprint $t) {
            $t->id();
            $t->foreignId('shopify_import_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('row_number');
            $t->string('handle')->nullable()->index();
            $t->text('message');
            $t->json('row_data')->nullable();
            $t->timestamps();
        });
        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path')->unique();
            $t->string('to_path');
            $t->unsignedSmallInteger('status_code')->default(301);
            $t->boolean('is_active')->default(true)->index();
            $t->unsignedBigInteger('hits')->default(0);
            $t->timestamp('last_hit_at')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['redirects', 'shopify_import_errors', 'shopify_imports', 'product_images', 'variant_attribute_value', 'product_variants', 'product_attribute_value', 'attribute_values', 'product_attributes', 'product_tag', 'collection_product', 'products', 'tags', 'collections', 'brands', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
