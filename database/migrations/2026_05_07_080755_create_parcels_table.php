<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->nullable()->unique();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->string('pickup_address');
            $table->string('delivery_address');
            $table->foreignId('parcel_type_id')->constrained()->onDelete('cascade');
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->decimal('total_charge', 10, 2)->nullable();
            $table->string('currency', 3)->default('TZS');
            $table->enum('payment_status', ['unpaid', 'pending_verification', 'paid', 'failed'])->default('unpaid');
            $table->enum('status', ['awaiting_payment', 'payment_pending_verification', 'ready_for_assignment', 'assigned', 'picked_up', 'in_transit', 'delivered', 'cancelled'])->default('awaiting_payment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};
