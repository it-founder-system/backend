<?php

namespace Tests\Feature\Database\Seeders;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_an_admin_from_environment_configuration(): void
    {
        config([
            'admin.name' => 'API Administrator',
            'admin.email' => 'admin@example.test',
            'admin.password' => 'a-secure-test-password',
        ]);

        $this->seed();
        $this->seed();

        $user = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('API Administrator', $user->name);
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('a-secure-test-password', $user->password));
    }

    public function test_database_seeder_rejects_an_admin_password_shorter_than_twelve_characters(): void
    {
        config([
            'admin.name' => 'API Administrator',
            'admin.email' => 'admin@example.test',
            'admin.password' => 'short',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Set an ADMIN_PASSWORD of at least 12 characters before running database seeders.');

        $this->seed();
    }
}
