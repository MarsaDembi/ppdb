<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('registration_id')->references('id')->on('registrations')->onDelete('cascade');
            $table->string('order_id')->unique();
            $table->string('snap_token')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('status', ['pending', 'settlement', 'capture', 'deny', 'cancel', 'expire', 'failure'])->default('pending');
            $table->string('payment_type')->nullable();         // gopay, bank_transfer, credit_card, dll
            $table->string('transaction_id')->nullable();       // ID dari Midtrans
            $table->string('va_number')->nullable();            // Nomor Virtual Account
            $table->string('bank')->nullable();                 // BNI, BCA, Mandiri, BRI
            $table->timestamp('paid_at')->nullable();
            $table->json('midtrans_response')->nullable();      // Simpan raw response Midtrans
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
