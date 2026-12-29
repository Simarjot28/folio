<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateUserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_user_with_a_username_and_password(): void
    {
        $response = $this->postJson('/api/users', [
            'username' => 'jane',
            'password' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.username', 'jane')
            ->assertJsonMissingPath('user.password');

        $user = User::where('username', 'jane')->firstOrFail();

        $this->assertSame('secret123', $user->password);
    }

    public function test_it_rejects_a_request_without_a_username(): void
    {
        $this->postJson('/api/users', [
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ])->assertUnprocessable()->assertJsonValidationErrors(['username']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_requires_a_username_and_a_valid_password(): void
    {
        $this->postJson('/api/users', [
            'password' => 'short',
        ])->assertUnprocessable()->assertJsonValidationErrors(['username', 'password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_rejects_duplicate_usernames(): void
    {
        $this->postJson('/api/users', [
            'username' => 'jane',
            'password' => 'secret123',
        ])->assertCreated();

        $this->postJson('/api/users', [
            'username' => 'jane',
            'password' => 'secret123',
        ])->assertUnprocessable()->assertJsonValidationErrors(['username']);

        $this->assertDatabaseCount('users', 1);
    }
}
