<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_pages_are_available(): void
    {
        $this->get('/login')->assertOk()->assertSee('Palavra-passe');
        $this->get('/register')->assertOk()->assertSee('Confirmar palavra-passe');
    }

    public function test_registration_creates_a_member_even_if_admin_is_submitted(): void
    {
        $this->post('/register', [
            'name' => 'Maria Teste', 'email' => 'maria@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'is_admin' => true,
        ])->assertRedirect(route('dashboard'));

        $user = User::firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->get('/admin')->assertForbidden();
    }

    public function test_registration_rejects_invalid_fields_and_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);
        $this->post('/register', [
            'name' => 'A', 'email' => 'existing@example.test',
            'password' => 'short', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_members_can_login_see_their_name_and_logout(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get('/dashboard')->assertOk()->assertSee($user->name)->assertSee('Sair')->assertDontSee('Acesso reservado');
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_invalid_passwords_are_rejected_and_login_is_rate_limited(): void
    {
        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_routes_require_authentication_and_admin_role(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $member = User::factory()->create();
        $this->actingAs($member)->get('/admin')->assertForbidden();
        $member->is_admin = true;
        $member->save();
        $this->actingAs($member)->get('/admin')->assertOk()->assertSee('Acesso reservado');
    }

    public function test_admin_role_cannot_be_mass_assigned(): void
    {
        $user = User::factory()->create();
        $user->fill(['is_admin' => true]);
        $user->save();
        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_admin_command_only_updates_existing_accounts_and_can_revoke_access(): void
    {
        $this->artisan('user:admin', ['email' => 'missing@example.test'])->assertFailed();
        $user = User::factory()->create();
        $this->artisan('user:admin', ['email' => $user->email])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
        $this->artisan('user:admin', ['email' => $user->email, '--revoke' => true])->assertSuccessful();
        $this->assertFalse($user->fresh()->is_admin);
    }
}
