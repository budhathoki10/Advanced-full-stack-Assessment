<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_agency_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('country', 100);
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 500)->nullable();
            $table->text('description')->nullable();
            // Coordinates used for Haversine distance sorting and weather lookups.
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('image_path')->nullable();
            $table->decimal('base_price', 10, 2);
            $table->unsignedSmallInteger('duration_days');
            $table->string('status', 20)->default('draft');
            $table->timestamps();

            $table->unique(['travel_agency_id', 'name', 'country']);
            $table->index('country');
            $table->index(['latitude', 'longitude']);
            $table->index(['travel_agency_id', 'status']);
            $table->index('base_price');
            $table->index('duration_days');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
