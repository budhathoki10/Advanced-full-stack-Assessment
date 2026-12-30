<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->date('departs_on');
            $table->date('returns_on');
            $table->unsignedSmallInteger('capacity');
            // Seats held by confirmed bookings; updated under row lock to prevent overselling.
            $table->unsignedSmallInteger('seats_taken')->default(0);
            $table->timestamps();

            $table->unique(['destination_id', 'departs_on']);
            $table->index('departs_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departures');
    }
};
