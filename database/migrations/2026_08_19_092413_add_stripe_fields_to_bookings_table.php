<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'stripe_session_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('stripe_session_id')
                    ->nullable()
                    ->after('payment_status');
            });
        }

        if (!Schema::hasColumn('bookings', 'stripe_payment_intent_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('stripe_payment_intent_id')
                    ->nullable()
                    ->after('stripe_session_id');
            });
        }

        if (!Schema::hasColumn('bookings', 'paid_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->timestamp('paid_at')
                    ->nullable()
                    ->after('stripe_payment_intent_id');
            });
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            [
                'stripe_session_id',
                'stripe_payment_intent_id',
                'paid_at',
            ],
            fn (string $column): bool => Schema::hasColumn('bookings', $column)
        ));

        if ($columns !== []) {
            Schema::table('bookings', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }
};