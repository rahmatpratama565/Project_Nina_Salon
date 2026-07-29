<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE payments
            MODIFY payment_status
            ENUM(
                'pending',
                'waiting_confirmation',
                'dp_paid',
                'paid',
                'rejected',
                'cancelled'
            )
            NOT NULL
            DEFAULT 'pending'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
            ALTER TABLE payments
            MODIFY payment_status
            ENUM(
                'pending',
                'dp_paid',
                'paid',
                'cancelled'
            )
            NOT NULL
            DEFAULT 'pending'
        ");
    }
};