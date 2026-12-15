<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('vehicle_categories');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('remember_token')->nullable();
            $table->string('role')->default('user');
            $table->timestamps();
        });

        Schema::create('vehicle_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table): void {
            $table->id();
            $table->string('vehicle_name');
            $table->string('brand');
            $table->string('model');
            $table->string('vehicle_number')->unique();
            $table->string('vehicle_type');
            $table->string('fuel_type');
            $table->string('transmission')->nullable();
            $table->integer('seats')->nullable();
            $table->decimal('price_per_day', 10, 2);
            $table->decimal('price_per_hour', 10, 2)->nullable();
            $table->string('status')->default('available');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function test_factory_uses_the_users_table_name_fields(): void
    {
        $user = User::factory()->make();

        $this->assertNotEmpty($user->first_name);
        $this->assertNotEmpty($user->last_name);
        $this->assertNotEmpty($user->phone);
        $this->assertArrayNotHasKey('name', $user->getAttributes());
    }

    public function test_database_seeder_creates_requested_data_and_is_idempotent(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('vehicle_categories', 2);
        $this->assertDatabaseCount('vehicles', 8);

        $admin = User::query()
            ->where('email', 'admin@example.com')
            ->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('password', $admin->password));

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'user',
        ]);
        $this->assertDatabaseHas('vehicle_categories', ['slug' => 'cars']);
        $this->assertDatabaseHas('vehicle_categories', ['slug' => 'bikes']);
        $this->assertSame(
            4,
            DB::table('vehicles')->where('vehicle_type', 'car')->count()
        );
        $this->assertSame(
            4,
            DB::table('vehicles')->where('vehicle_type', 'bike')->count()
        );
    }
}
