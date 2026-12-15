<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ProfileSecurityTest extends TestCase
{
    public function test_profile_requires_authentication(): void
    {
        $this->get('/profile/1')
            ->assertRedirect(route('login'));
    }

    public function test_profile_uses_the_authenticated_user_instead_of_the_url_id(): void
    {
        $authenticatedUser = new User();
        $authenticatedUser->forceFill([
            'id' => 7,
            'first_name' => 'Current',
            'created_at' => now(),
        ]);

        $this->actingAs($authenticatedUser)
            ->get('/profile/999')
            ->assertOk()
            ->assertViewHas(
                'user',
                fn (User $user): bool => $user === $authenticatedUser
            );
    }

    public function test_profile_update_uses_the_authenticated_user_instead_of_the_url_id(): void
    {
        $authenticatedUser = new class extends User {
            public bool $wasSaved = false;

            public function save(array $options = []): bool
            {
                $this->wasSaved = true;

                return true;
            }
        };
        $authenticatedUser->forceFill(['id' => 7]);

        $this->actingAs($authenticatedUser)
            ->put('/profile/999', [
                'first_name' => 'Updated',
                'last_name' => 'User',
                'phone' => '1234567890',
            ])
            ->assertRedirect(route('profile', 7));

        $this->assertTrue($authenticatedUser->wasSaved);
        $this->assertSame('Updated', $authenticatedUser->first_name);
        $this->assertSame('User', $authenticatedUser->last_name);
        $this->assertSame('1234567890', $authenticatedUser->phone);
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = new User();
        $user->fill(['role' => 'admin']);

        $this->assertNull($user->getAttribute('role'));
    }
}
