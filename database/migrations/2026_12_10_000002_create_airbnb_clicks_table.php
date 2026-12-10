<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('airbnb_clicks', function (Blueprint $table) { $table->id(); $table->string('property_slug'); $table->string('ip_hash',64)->nullable(); $table->string('user_agent',500)->nullable(); $table->string('referrer',500)->nullable(); $table->timestamp('created_at')->useCurrent(); $table->index(['property_slug','created_at']); }); }
    public function down(): void { Schema::dropIfExists('airbnb_clicks'); }
};
