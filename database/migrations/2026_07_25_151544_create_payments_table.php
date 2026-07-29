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

            $table->foreignId('reservation_id')
                ->constrained()
                ->cascadeOnDelete();

            // midtrans / cod
            $table->enum('payment_method', [
                'midtrans',
                'cod'
            ]);

            // dp / full
            $table->enum('payment_type', [
                'dp',
                'full'
            ]);

            $table->decimal('total_amount',12,2);

            $table->decimal('dp_amount',12,2)->nullable();

            $table->decimal('remaining_amount',12,2)->nullable();

            $table->enum('payment_status',[
                'pending',
                'dp_paid',
                'paid',
                'cancelled'
            ])->default('pending');

            $table->string('transaction_code')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};