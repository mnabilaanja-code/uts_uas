<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Registrasi Peserta');
    }

    public function test_user_can_register_exclusively_as_peserta(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            // Attempted privilege escalation should be ignored.
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('peserta.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_PESERTA, $user->role);
        $this->assertTrue(Hash::check('secret1234', $user->password));
    }

    public function test_register_validates_duplicate_email_and_password_confirmation(): void
    {
        User::factory()->create(['email' => 'dup@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Duplikat',
            'email' => 'dup@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
    }

    public function test_peserta_can_login_and_reach_peserta_dashboard(): void
    {
        $peserta = User::factory()->create([
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
            'role' => User::ROLE_PESERTA,
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect(route('peserta.dashboard'));
        $this->assertAuthenticatedAs($peserta);
    }

    public function test_admin_can_login_and_reach_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@example.com',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'peserta@example.com',
            'password' => 'secret1234',
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'peserta@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_middleware_enforces_dashboard_access(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $admin = User::factory()->admin()->create();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('peserta.dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs($peserta)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('peserta.dashboard'))
            ->assertForbidden();

        $this->actingAs($peserta)
            ->get(route('peserta.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_database_seeder_creates_admin_and_two_peserta_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 3);
        $this->assertSame(1, User::where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(2, User::where('role', User::ROLE_PESERTA)->count());

        $this->assertDatabaseHas('users', [
            'email' => 'admin@limbah.test',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'peserta@limbah.test',
            'role' => User::ROLE_PESERTA,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'peserta2@limbah.test',
            'role' => User::ROLE_PESERTA,
        ]);
    }
}
