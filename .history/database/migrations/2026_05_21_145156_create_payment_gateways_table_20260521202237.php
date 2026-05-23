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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Razorpay, Stripe, PayPal, UPI, Bank Transfer
            $table->string('code')->unique(); // razorpay, stripe, paypal, upi, bank_transfer
            $table->boolean('is_active')->default(false);
            $table->boolean('is_default')->default(false);
            $table->enum('mode', ['sandbox', 'live'])->default('sandbox');
            $table->text('description')->nullable();
            $table->json('credentials')->nullable(); // API keys, secrets, merchant ids
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
