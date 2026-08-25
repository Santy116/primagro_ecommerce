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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('payment_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('transaction_number', 50)->unique();
            $table->dateTime('transaction_date');
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', [
                'berhasil',
                'gagal',
                'dibatalkan',
            ])->default('berhasil');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};