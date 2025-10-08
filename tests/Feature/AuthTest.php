<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login(): void
    {
        // First seed roles
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        
        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);
        $response->assertCreated()->assertJsonPath('data.user.email', 'john@example.com');

        $response = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);
        $response->assertOk()->assertJsonStructure(['data' => ['user', 'token']]);
    }
}


