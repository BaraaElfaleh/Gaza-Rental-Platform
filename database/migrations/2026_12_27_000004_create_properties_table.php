<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->enum('property_type', ['apartment', 'villa', 'studio', 'office', 'land']);
            $table->unsignedInteger('rooms_count')->default(0);
            $table->unsignedInteger('area_sqm');
            // new listings stay hidden until an admin approves them
            $table->enum('status', ['available', 'rented', 'inactive'])->default('inactive')->index();
            $table->foreignId('address_id')->constrained()->restrictOnDelete();
            $table->foreignId('landlord_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
