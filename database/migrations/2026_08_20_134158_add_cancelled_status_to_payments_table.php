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
            ALTER TABLE `payments`
            MODIFY `status`
            ENUM(
                'pending',
                'paid',
                'failed',
                'expired',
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
        /*
         * Sebelum nilai enum `cancelled` dihapus,
         * ubah data cancelled menjadi failed agar rollback
         * tidak menghasilkan nilai enum yang tidak valid.
         */
        DB::table('payments')
            ->where('status', 'cancelled')
            ->update([
                'status' => 'failed',
            ]);

        DB::statement("
            ALTER TABLE `payments`
            MODIFY `status`
            ENUM(
                'pending',
                'paid',
                'failed',
                'expired'
            )
            NOT NULL
            DEFAULT 'pending'
        ");
    }
};