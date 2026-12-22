<?php

namespace Tests\Feature\Api;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_reader_and_returns_success_message(): void
    {
        Role::factory()->create(['name' => Role::READER]);

        $response = $this->postJson(route('api.signin.submit'), [
            'name' => 'API Читатель',
            'email' => 'api-reader@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertOk()->assertJson([
            'success' => 'Регистрация прошла успешно! Теперь вы можете войти.',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'api-reader@example.com',
        ]);
        $this->assertTrue(User::where('email', 'api-reader@example.com')->firstOrFail()->isReader());
    }

    public function test_registration_returns_422_for_unconfirmed_password(): void
    {
        Role::factory()->create(['name' => Role::READER]);

        $response = $this->postJson(route('api.signin.submit'), [
            'name' => 'API Читатель',
            'email' => 'api-reader@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'different',
        ]);

        $response->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->assertDatabaseMissing('users', ['email' => 'api-reader@example.com']);
    }

    public function test_signin_and_login_pages_return_successful_responses(): void
    {
        $this->getJson(route('api.signin.form'))->assertOk();
        $this->getJson(route('api.login'))->assertOk();
    }

    public function test_login_with_valid_credentials_returns_token_for_protected_routes(): void
    {
        $user = User::factory()->for(Role::factory(), 'role')->create(['password' => 'secret123']);

        $response = $this->postJson(route('api.login.submit'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJson(['success' => 'Вы успешно вошли в систему.'])
            ->assertJsonStructure(['token']);

        $token = $response->json('token');
        $this->assertIsString($token);

        $this->withToken($token)->getJson(route('api.articles.create'))->assertForbidden();
    }

    public function test_login_token_allows_access_to_moderator_only_routes(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator(), 'role')->create(['password' => 'secret123']);

        $token = $this->postJson(route('api.login.submit'), [
            'email' => $moderator->email,
            'password' => 'secret123',
        ])->assertOk()->json('token');

        $this->withToken($token)->getJson(route('api.articles.create'))->assertOk();
    }

    public function test_login_with_wrong_password_returns_401_with_error_message(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $response = $this->postJson(route('api.login.submit'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertUnauthorized()->assertJson([
            'errors' => ['email' => 'Неверный email или пароль.'],
        ]);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $this->withToken($token)->postJson(route('api.logout'))
            ->assertOk()
            ->assertJson(['success' => 'Вы вышли из системы.']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertNull(PersonalAccessToken::findToken($token));
    }

    public function test_logout_without_token_returns_401(): void
    {
        $this->postJson(route('api.logout'))->assertUnauthorized();
    }
}
