<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_json_credentials_return_a_bearer_token(): void
    {
        User::factory()->create([
            'email' => 'login@example.test',
            'password' => 'correct-horse-battery',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'login@example.test',
            'password' => 'correct-horse-battery',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in'])
            ->assertJsonPath('token_type', 'bearer');
    }
}
