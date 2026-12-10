<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('properties', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->string('short_description'); $table->longText('description'); $table->string('area'); $table->string('city')->default('Bangalore'); $table->string('address')->nullable(); $table->string('property_type'); $table->unsignedTinyInteger('bedrooms'); $table->unsignedTinyInteger('bathrooms')->default(1); $table->unsignedTinyInteger('max_guests'); $table->decimal('price_per_night',10,2)->nullable(); $table->string('airbnb_url'); $table->string('map_embed_url')->nullable(); $table->json('amenities')->nullable(); $table->text('house_rules')->nullable(); $table->string('cover_image')->nullable(); $table->json('gallery')->nullable(); $table->boolean('is_featured')->default(false); $table->string('status')->default('draft'); $table->unsignedInteger('sort_order')->default(0); $table->string('meta_title')->nullable(); $table->text('meta_description')->nullable(); $table->timestamps(); $table->softDeletes(); }); }
    public function down(): void { Schema::dropIfExists('properties'); }
};
