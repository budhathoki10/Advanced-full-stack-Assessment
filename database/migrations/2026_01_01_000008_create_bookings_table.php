<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            // Restrict: bookings are history and must block destructive deletes.
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('departure_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('travellers');
            // pending | confirmed | rejected | cancelled | completed
            $table->string('status', 20)->default('pending');
            // Offline payment tracking: unpaid | partial | paid | refunded
            $table->string('payment_status', 20)->default('unpaid');
            // Price snapshots, so later package edits never alter past bookings.
            $table->decimal('unit_price', 10, 2);
            $table->decimal('activities_total', 10, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index(['departure_id', 'status']);
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
