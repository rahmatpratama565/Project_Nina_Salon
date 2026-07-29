<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('reservations', function (Blueprint $table) {

    $table->id();

    $table->foreignId('user_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('service_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->date('reservation_date');

    $table->time('reservation_time')->nullable();

    // Simpan harga saat reservasi dibuat
    $table->decimal('total_price', 12, 2);

    $table->enum('status', [
        'pending',
        'approved',
        'rejected',
        'cancel',
        'completed'
    ])->default('pending');

    $table->text('notes')->nullable();

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};