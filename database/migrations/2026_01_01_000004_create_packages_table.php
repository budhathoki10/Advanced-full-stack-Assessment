<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_agency_id')->constrained()->cascadeOnDelete();
            // Restrict: a destination in use by a package cannot be deleted.
            $table->foreignId('destination_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 500)->nullable();
            $table->text('description')->nullable();
            $table->decimal('base_price', 10, 2);
            $table->unsignedSmallInteger('duration_days');
            $table->string('image_path')->nullable();
            $table->string('status', 20)->default('draft'); // draft | published
            $table->timestamps();

            $table->index(['status', 'destination_id']);
            $table->index(['travel_agency_id', 'status']);
            $table->index('base_price');
            $table->index('duration_days');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
