<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            // ================= ID =================

            $table->id();

            // ================= USER =================

            $table->string('name');

            $table->string('email')->unique();

            // ================= PHONE =================

            $table->string('phone')->nullable();

            // ================= EMAIL VERIFIED =================

            $table->timestamp('email_verified_at')->nullable();

            // ================= PASSWORD =================

            $table->string('password');

            // ================= ROLE =================

            $table->foreignId('role_id')
                ->constrained()
                ->cascadeOnDelete();

            // ================= TOKEN =================

            $table->rememberToken();

            // ================= TIMESTAMP =================

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};