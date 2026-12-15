<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CouponMigrationTest extends TestCase
{
    public function test_coupon_migrations_create_and_remove_coupon_fields(): void
    {
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('bookings');
        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->decimal('total_amount', 10, 2);
        });

        $couponMigration = require database_path(
            'migrations/2026_12_15_000001_create_coupons_table.php'
        );
        $bookingMigration = require database_path(
            'migrations/2026_12_15_000002_add_coupon_discount_to_bookings_table.php'
        );

        $couponMigration->up();
        $bookingMigration->up();

        $this->assertTrue(Schema::hasTable('coupons'));
        $this->assertTrue(Schema::hasColumn('bookings', 'discount_amount'));
        $this->assertTrue(Schema::hasColumn('bookings', 'coupon_code'));

        $bookingMigration->down();
        $couponMigration->down();

        $this->assertFalse(Schema::hasColumn('bookings', 'discount_amount'));
        $this->assertFalse(Schema::hasColumn('bookings', 'coupon_code'));
        $this->assertFalse(Schema::hasTable('coupons'));
    }
}
