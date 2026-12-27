<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_can_login_and_get_token(): void
    {
        $user = User::factory()->create([
            'email' => 'admin.test@pinto.edu.co',
            'password' => Hash::make('Password123!'),
            'role' => 'administrador',
            'status' => 'activo',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['message', 'token', 'token_type', 'user'])
            ->assertJsonPath('user.role', 'administrador');
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'inactivo@pinto.edu.co',
            'password' => Hash::make('Password123!'),
            'status' => 'inactivo',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'Password123!',
        ]);

        $response->assertForbidden()
            ->assertJsonPath('message', "El usuario se encuentra en estado 'inactivo' y no puede iniciar sesión.");
    }

    public function test_authenticated_user_can_view_and_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password123!'),
            'role' => 'aprendiz',
            'status' => 'activo',
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/auth/profile', [
                'phone' => '3109998877',
                'address' => 'Nueva Dirección 123',
            ])
            ->assertOk()
            ->assertJsonPath('data.phone', '3109998877');

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/auth/password', [
                'current_password' => 'Password123!',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ])
            ->assertOk();

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create(['status' => 'activo']);
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
