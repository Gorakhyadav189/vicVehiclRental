<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->string('stripe_refund_id')
                ->nullable()
                ->after('stripe_payment_intent_id');

            $table->decimal('refund_amount', 10, 2)
                ->nullable()
                ->after('stripe_refund_id');

            $table->timestamp('refunded_at')
                ->nullable()
                ->after('refund_amount');

        });
    }


    public function down(): void
    {
        Schema::table('boockings', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_refund_id',
                'refund_amount',
                'refunded_at',
            ]);

        });
    }
};
