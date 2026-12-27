<?php

namespace Tests\Feature\Auth;

use App\Models\University;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_profile_with_university_details(): void
    {
        $university = University::query()->create(['name' => 'Example University']);
        $user = User::factory()->create();
        $user->university()->associate($university)->save();

        $this->actingAs($user, 'api')
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('university.id', $university->id)
            ->assertJsonMissingPath('password');
    }

    public function test_authenticated_user_can_update_name_email_and_university(): void
    {
        $university = University::query()->create(['name' => 'Example University']);
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user, 'api')
            ->patchJson('/api/auth/me', [
                'name' => 'Updated Name',
                'email' => 'updated@example.test',
                'university_id' => $university->id,
            ])
            ->assertOk()
            ->assertJsonPath('name', 'Updated Name')
            ->assertJsonPath('email', 'updated@example.test')
            ->assertJsonPath('university.id', $university->id)
            ->assertJsonMissingPath('password');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.test',
            'email_verified_at' => null,
            'university_id' => $university->id,
            'role' => 'student',
        ]);
    }

    public function test_profile_update_rejects_attempts_to_change_the_user_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')
            ->patchJson('/api/auth/me', ['role' => 'admin'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'student',
        ]);
    }

    public function test_profile_update_rejects_a_university_that_does_not_exist(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')
            ->patchJson('/api/auth/me', ['university_id' => 999])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('university_id');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'university_id' => null,
        ]);
    }

    public function test_unauthenticated_user_cannot_update_a_profile(): void
    {
        $this->patchJson('/api/auth/me', ['name' => 'Changed Name'])
            ->assertUnauthorized();
    }

    public function test_user_can_change_password_after_confirming_current_password(): void
    {
        $user = User::factory()->create(['password' => 'current-password']);

        $this->actingAs($user, 'api')
            ->putJson('/api/auth/me/password', [
                'current_password' => 'current-password',
                'password' => 'NewSecure123',
                'password_confirmation' => 'NewSecure123',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Password changed successfully.');

        $this->assertTrue(Hash::check('NewSecure123', $user->fresh()->password));
    }

    public function test_password_change_rejects_an_incorrect_current_password(): void
    {
        $user = User::factory()->create(['password' => 'current-password']);

        $this->actingAs($user, 'api')
            ->putJson('/api/auth/me/password', [
                'current_password' => 'wrong-password',
                'password' => 'NewSecure123',
                'password_confirmation' => 'NewSecure123',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('current_password');

        $this->assertTrue(Hash::check('current-password', $user->fresh()->password));
    }
}
