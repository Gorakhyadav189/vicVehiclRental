<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'discount_amount')) {
            Schema::table('bookings', function (Blueprint $table): void {
                $table->decimal('discount_amount', 10, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('bookings', 'coupon_code')) {
            Schema::table('bookings', function (Blueprint $table): void {
                $table->string('coupon_code', 50)->nullable();
            });
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['discount_amount', 'coupon_code'],
            fn (string $column): bool => Schema::hasColumn('bookings', $column)
        ));

        if ($columns !== []) {
            Schema::table('bookings', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }
};
