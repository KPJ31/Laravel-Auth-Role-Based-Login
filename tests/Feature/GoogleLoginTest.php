<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_registration_supplies_a_hashed_password_and_reuses_the_account(): void
    {
        Socialite::fake('google', (new GoogleUser)->map([
            'id' => 'google-test-id',
            'name' => 'Google User',
            'email' => 'google@example.com',
        ]));

        $this->get('/auth/google/callback')->assertRedirect(route('user.dashboard'));

        $user = User::where('google_id', 'google-test-id')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertNotEmpty($user->password);
        $this->assertFalse(Hash::needsRehash($user->password));
        $this->assertAuthenticatedAs($user);
        $password = $user->password;

        $this->post('/logout');
        $this->get('/auth/google/callback')->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseCount('users', 1);
        $this->assertSame($password, $user->fresh()->password);
        $this->assertAuthenticatedAs($user);
    }
}