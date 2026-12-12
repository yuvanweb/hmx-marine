<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();           // engine | electrical | navigation | safety | ship-stores
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('name', 180);
            $table->string('part_number', 80)->nullable();
            $table->string('manufacturer', 120)->nullable();
            $table->text('summary');
            $table->longText('description')->nullable();    // HTMLPurifier-sanitised
            $table->json('specs')->nullable();              // [{"label": "Scope", "value": "…"}, …]
            $table->string('unit', 30)->nullable();         // pcs | set | lot
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->timestamps();

            $table->index(['product_category_id', 'is_active', 'sort_order']);
            $table->fullText(['name', 'summary', 'part_number', 'manufacturer']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
    }
};
