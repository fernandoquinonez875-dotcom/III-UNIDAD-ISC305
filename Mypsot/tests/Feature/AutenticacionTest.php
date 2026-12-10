<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_api_valido_devuelve_token(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);

        $this->postJson('/api/login', ['email' => $usuario->email, 'password' => 'secreto123'])
            ->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'expires_at', 'user' => ['id', 'name', 'email']])
            ->assertJsonMissingPath('user.password');
    }

    public function test_login_api_invalido_responde_401(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);

        $this->postJson('/api/login', ['email' => $usuario->email, 'password' => 'otra-clave'])->assertUnauthorized();
        $this->postJson('/api/login', [])->assertUnprocessable();
    }

    public function test_login_api_limita_intentos(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/login', ['email' => 'nadie@example.com', 'password' => 'x']);
        }
        $this->postJson('/api/login', ['email' => 'nadie@example.com', 'password' => 'x'])->assertStatus(429);
    }

    public function test_me_sin_token_responde_401_y_con_token_200(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();

        $usuario = User::factory()->create();
        $token = $usuario->createToken('api', ['*'], now()->addHours(2))->plainTextToken;

        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('id', $usuario->id);
    }

    public function test_logout_revoca_el_token_actual(): void
    {
        $usuario = User::factory()->create();
        $token = $usuario->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_token_vencido_no_autentica(): void
    {
        $usuario = User::factory()->create();
        $token = $usuario->createToken('api', ['*'], now()->subMinute())->plainTextToken;

        $this->withToken($token)->getJson('/api/categorias')->assertUnauthorized();
    }
}
