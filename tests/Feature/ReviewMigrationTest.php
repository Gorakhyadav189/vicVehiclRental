<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReviewMigrationTest extends TestCase
{
    public function test_reviews_migration_creates_and_drops_the_review_table(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('users');

        foreach (['users', 'vehicles', 'bookings'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table): void {
                $table->id();
            });
        }

        $migration = require database_path(
            'migrations/2026_12_15_000003_create_reviews_table.php'
        );

        $migration->up();

        $this->assertTrue(Schema::hasTable('reviews'));
        $this->assertTrue(Schema::hasColumn('reviews', 'booking_id'));
        $this->assertTrue(Schema::hasColumn('reviews', 'rating'));
        $this->assertTrue(Schema::hasColumn('reviews', 'status'));

        $migration->down();

        $this->assertFalse(Schema::hasTable('reviews'));
    }
}
