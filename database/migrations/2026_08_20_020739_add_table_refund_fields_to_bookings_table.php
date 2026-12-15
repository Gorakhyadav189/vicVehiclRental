<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'stripe_refund_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('stripe_refund_id')
                    ->nullable()
                    ->after('stripe_payment_intent_id');
            });
        }

        if (!Schema::hasColumn('bookings', 'refund_amount')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->decimal('refund_amount', 10, 2)
                    ->nullable()
                    ->after('stripe_refund_id');
            });
        }

        if (!Schema::hasColumn('bookings', 'refunded_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->timestamp('refunded_at')
                    ->nullable()
                    ->after('refund_amount');
            });
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            [
                'stripe_refund_id',
                'refund_amount',
                'refunded_at',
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
