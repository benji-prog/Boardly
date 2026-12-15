<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthTest extends TestCase
{
    private function register(array $values = []): \Illuminate\Testing\TestResponse
    {
        return $this->postJson('/api/register', $values + [
            'email' => 'Teszt@Example.com',
            'username' => 'Teszt_Elek',
            'full_name' => 'Teszt Elek',
            'password' => 'titkos123',
            'password_confirmation' => 'titkos123',
        ]);
    }

    public function test_registration_lowercases_and_logs_in(): void
    {
        $this->register()
            ->assertCreated()
            ->assertJsonPath('email', 'teszt@example.com')
            ->assertJsonPath('username', 'teszt_elek')
            ->assertJsonPath('theme', 'system')
            ->assertJsonMissingPath('password_hash');

        $this->getJson('/api/me')->assertOk()->assertJsonPath('username', 'teszt_elek');
        $this->getJson('/api/session')->assertOk()->assertJsonPath('user.username', 'teszt_elek');
    }

    public function test_login_and_logout_use_the_session(): void
    {
        $this->register();
        $this->postJson('/api/logout')->assertNoContent();
        $this->getJson('/api/me')->assertUnauthorized();

        $this->postJson('/api/login', ['email' => 'TESZT@example.com', 'password' => 'titkos123'])
            ->assertOk()->assertJsonPath('username', 'teszt_elek');
        $this->getJson('/api/me')->assertOk();
    }

    public function test_protected_endpoints_require_login(): void
    {
        $this->getJson('/api/session')->assertOk()->assertJsonPath('user', null);
        $this->getJson('/api/me')->assertUnauthorized();
        $this->patchJson('/api/me', ['theme' => 'dark'])->assertUnauthorized();
    }

    public function test_invalid_username_is_rejected(): void
    {
        $this->register(['username' => 'ab'])->assertUnprocessable()->assertJsonValidationErrors('username');
        $this->register(['username' => 'kiss-anna'])->assertUnprocessable()->assertJsonValidationErrors('username');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->register();
        $this->postJson('/api/logout');

        $this->postJson('/api/login', ['email' => 'teszt@example.com', 'password' => 'rossz'])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_profile_and_theme_can_be_updated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->patchJson('/api/me', ['full_name' => 'Új Név', 'theme' => 'dark'])
            ->assertOk()->assertJsonPath('full_name', 'Új Név')->assertJsonPath('theme', 'dark');
        $this->patchJson('/api/me', ['theme' => 'pink'])->assertUnprocessable();
    }

    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->putJson('/api/me/password', ['current_password' => 'rossz', 'password' => 'ujjelszo1', 'password_confirmation' => 'ujjelszo1'])
            ->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->putJson('/api/me/password', ['current_password' => 'password', 'password' => 'ujjelszo1', 'password_confirmation' => 'ujjelszo1'])
            ->assertNoContent();

        $this->postJson('/api/logout');
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'ujjelszo1'])->assertOk();
    }

    public function test_inactive_account_cannot_log_in(): void
    {
        $user = User::factory()->create();
        $user->is_active = false;
        $user->save();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertUnprocessable();
    }

    public function test_messages_follow_the_selected_language(): void
    {
        $this->postJson('/api/register', [], ['Accept-Language' => 'hu'])
            ->assertJsonPath('errors.username.0', 'A(z) felhasználónév megadása kötelező.');

        $this->postJson('/api/register', [], ['Accept-Language' => 'en'])
            ->assertJsonPath('errors.username.0', 'The username field is required.');
    }

    public function test_status_shows_row_counts_only_to_admins(): void
    {
        $this->getJson('/api/status')->assertJsonPath('database.tables.0.rows', null);

        $admin = User::factory()->create();
        $admin->system_role = 'admin';
        $admin->save();
        $this->actingAs($admin);
        $this->getJson('/api/status')->assertJsonPath('database.tables.0.rows', 1);
    }
}
