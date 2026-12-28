<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_prices', function (Blueprint $table) {
            $table->id();
            $table->enum('rental_period', ['daily', 'monthly', 'yearly']);
            $table->string('season_type', 45)->default('regular');
            $table->decimal('price', 10, 2);
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->unique(['property_id', 'rental_period', 'season_type']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_prices');
    }
};
