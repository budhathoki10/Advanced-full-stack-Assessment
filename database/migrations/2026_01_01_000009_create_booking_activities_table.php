<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('quantity');
            $table->decimal('unit_price', 10, 2); // snapshot at booking time
            $table->decimal('line_total', 12, 2);
            $table->timestamps();

            $table->unique(['booking_id', 'activity_id']);
            $table->index('activity_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_activities');
    }
};
