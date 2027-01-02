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
    Schema::create('property_services', function (Blueprint $table) {
        $table->foreignId('property_id')->constrained()->cascadeOnDelete();
        $table->foreignId('service_id')->constrained()->restrictOnDelete();
        $table->decimal('price', 10, 2)->default(0);
        $table->boolean('is_available')->default(true);
        $table->primary(['property_id', 'service_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_services');
    }
};