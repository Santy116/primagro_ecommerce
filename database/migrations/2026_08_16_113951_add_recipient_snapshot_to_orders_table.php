<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')
                ->nullable()
                ->after('user_id');

            $table->string('recipient_email')
                ->nullable()
                ->after('recipient_name');

            $table->string('recipient_phone', 30)
                ->nullable()
                ->after('recipient_email');

            $table->text('shipping_address')
                ->nullable()
                ->after('recipient_phone');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'recipient_name',
                'recipient_email',
                'recipient_phone',
                'shipping_address',
            ]);
        });
    }
};