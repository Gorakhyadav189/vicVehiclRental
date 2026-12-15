<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminCouponTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('coupons');
        Schema::create('coupons', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('type');
            $table->decimal('value', 10, 2);
            $table->decimal('min_amount', 10, 2)->default(0);
            $table->decimal('max_discount', 10, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $admin = new User();
        $admin->forceFill(['id' => 1, 'role' => 'admin']);
        $this->actingAs($admin);
    }

    public function test_admin_can_create_update_and_delete_a_coupon(): void
    {
        $this->post(route('admin.coupons.store'), [
            'code' => ' spring-10 ',
            'type' => 'percent',
            'value' => 10,
            'min_amount' => 500,
            'max_discount' => 200,
            'usage_limit' => 20,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', [
            'code' => 'SPRING-10',
            'type' => 'percent',
            'value' => 10,
            'is_active' => 1,
        ]);

        $couponId = (int) \Illuminate\Support\Facades\DB::table('coupons')
            ->where('code', 'SPRING-10')
            ->value('id');

        $this->get(route('admin.coupons.edit', $couponId))
            ->assertOk()
            ->assertSee('SPRING-10');

        $this->put(route('admin.coupons.update', $couponId), [
            'code' => 'spring-15',
            'type' => 'percent',
            'value' => 15,
            'min_amount' => 500,
            'is_active' => '1',
        ])->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', [
            'id' => $couponId,
            'code' => 'SPRING-15',
            'value' => 15,
        ]);

        $this->delete(route('admin.coupons.destroy', $couponId))
            ->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseMissing('coupons', ['id' => $couponId]);
    }

    public function test_admin_coupon_views_render_and_percent_is_capped_at_one_hundred(): void
    {
        $this->get(route('admin.coupons.index'))->assertOk();
        $this->get(route('admin.coupons.create'))->assertOk();

        $this->from(route('admin.coupons.create'))
            ->post(route('admin.coupons.store'), [
                'code' => 'TOOMUCH',
                'type' => 'percent',
                'value' => 101,
                'min_amount' => 0,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.coupons.create'))
            ->assertSessionHasErrors('value');

        $this->assertDatabaseCount('coupons', 0);
    }
}
