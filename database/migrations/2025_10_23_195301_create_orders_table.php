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
        // "origin": ["START_LATITUDE", "START_LONGITUDE"],
        // "destination": ["END_LATITUDE", "END_LONGITUDE"]
        // "distance": <total_distance>,
        // "status": "UNASSIGNED"
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->json('origin');
            $table->json('destination');
            $table->integer('distance');
            $table->enum('status', ['UNASSIGNED', 'TAKEN', 'FINISHED'])->default('UNASSIGNED');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
