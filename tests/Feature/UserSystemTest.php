<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_only_a_normal_user(): void
    {
        $this->get('/register')->assertOk()->assertDontSee('<select name="role"', false);
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect(route('user.dashboard'));

        $user = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_seeder_and_login(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('users', 1);

        $this->post('/login', [
            'email' => 'admin@admin.com',
            'password' => 'admin@admin.com',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/dashboard')->assertOk()->assertSee('Create User');
        $this->get('/login')->assertRedirect('/dashboard');
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_login_shows_only_their_profile(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('user.dashboard'));

        $this->get('/user/dashboard')->assertOk()
            ->assertSee($user->email)->assertDontSee($other->email);
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guests_and_normal_users_cannot_manage_users(): void
    {
        $target = User::factory()->create(['role' => 'user']);
        $routes = [
            ['GET', '/admin/dashboard'],
            ['GET', '/admin/users/create'],
            ['POST', '/admin/users'],
            ['GET', "/admin/users/{$target->id}/edit"],
            ['PUT', "/admin/users/{$target->id}"],
            ['DELETE', "/admin/users/{$target->id}"],
        ];

        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertRedirect('/login');
        }

        $this->actingAs(User::factory()->create(['role' => 'user']));

        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertRedirect('/login');
        }

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_admin_can_create_update_and_delete_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $this->get('/admin/users/create')->assertOk();
        $this->post('/admin/users', [
            'name' => 'Created User',
            'email' => 'created@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));

        $user = User::where('email', 'created@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertAuthenticatedAs($admin);
        $this->get("/admin/users/{$user->id}/edit")->assertOk();
        $this->put("/admin/users/{$user->id}", [
            'name' => 'Updated User',
            'email' => $user->email,
            'password' => '',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(Hash::check('secret123', $user->fresh()->password));
        $this->assertSame('Updated User', $user->fresh()->name);

        $this->put("/admin/users/{$user->id}", [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
        $this->get('/admin/dashboard')->assertSee('updated@example.com');

        $this->delete("/admin/users/{$user->id}")->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->delete("/admin/users/{$admin->id}")->assertForbidden();
        $this->put("/admin/users/{$admin->id}", [])->assertForbidden();
    }

    public function test_invalid_registration_login_and_duplicate_email_are_rejected(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->post('/register', [
            'name' => '',
            'email' => $user->email,
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'incorrect',
        ])->assertSessionHas('error');
        $this->assertGuest();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->put("/admin/users/{$user->id}", [
            'name' => 'User',
            'email' => $admin->email,
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 2);
    }
}