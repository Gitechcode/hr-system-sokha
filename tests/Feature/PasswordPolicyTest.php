<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function createSyntheticActor(string $password = 'SyntheticPass12!'): User
    {
        return User::factory()->create([
            'name' => 'Synthetic Tester',
            'email' => 'tester@example.test',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);
    }

    public function test_users_ui_enforces_12_character_minimum_on_create_and_reset_forms(): void
    {
        $actor = $this->createSyntheticActor();

        $response = $this->actingAs($actor)->get(route('users.index'));

        $response->assertOk();
        $response->assertSee('Password (min 12) *', false);
        $response->assertSee('id="u-pass" name="password" required minlength="12" autocomplete="new-password"', false);
        $response->assertSee('placeholder="New password (min 12, optional)" minlength="12" autocomplete="new-password"', false);
        $response->assertDontSee('min 6', false);
        $response->assertDontSee('minlength="6"', false);
    }

    public function test_unauthenticated_requests_to_user_management_redirect_to_login(): void
    {
        $target = User::factory()->create([
            'email' => 'target@example.test',
            'password' => Hash::make('OriginalPass12!'),
            'role' => 'officer',
        ]);

        $this->get(route('users.index'))->assertRedirect(route('login'));
        $this->post(route('users.store'), [
            'name' => 'Blocked User',
            'email' => 'blocked@example.test',
            'password' => 'ValidPass123!',
            'role' => 'officer',
        ])->assertRedirect(route('login'));
        $this->patch(route('users.update', $target), [
            'role' => 'manager',
            'new_password' => 'NewValidPass12!',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', ['email' => 'blocked@example.test']);
        $this->assertSame('officer', $target->fresh()->role);
    }

    public function test_create_user_rejects_passwords_shorter_than_12_characters(): void
    {
        $actor = $this->createSyntheticActor();

        foreach (['123456', '12345678901'] as $shortPassword) {
            $response = $this->actingAs($actor)
                ->from(route('users.index'))
                ->post(route('users.store'), [
                    'name' => 'Short Pass User',
                    'email' => 'short-' . strlen($shortPassword) . '@example.test',
                    'password' => $shortPassword,
                    'role' => 'officer',
                ]);

            $response->assertRedirect(route('users.index'));
            $response->assertSessionHasErrors('password');
            $this->assertDatabaseMissing('users', [
                'email' => 'short-' . strlen($shortPassword) . '@example.test',
            ]);
        }
    }

    public function test_create_user_accepts_12_character_password_and_hashes_it(): void
    {
        $actor = $this->createSyntheticActor();
        $plainPassword = 'TwelveChar1!'; // exactly 12 characters

        $response = $this->actingAs($actor)
            ->from(route('users.index'))
            ->post(route('users.store'), [
                'name' => 'Valid User',
                'email' => 'valid@example.test',
                'password' => $plainPassword,
                'role' => 'manager',
            ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHasNoErrors();

        $created = User::where('email', 'valid@example.test')->firstOrFail();
        $this->assertNotSame($plainPassword, $created->password);
        $this->assertTrue(Hash::check($plainPassword, $created->password));
    }

    public function test_reset_password_rejects_passwords_shorter_than_12_characters(): void
    {
        $actor = $this->createSyntheticActor();
        $originalPassword = 'OriginalPass12!';
        $target = User::factory()->create([
            'email' => 'target@example.test',
            'password' => Hash::make($originalPassword),
            'role' => 'officer',
        ]);

        foreach (['123456', '12345678901'] as $shortPassword) {
            $response = $this->actingAs($actor)
                ->from(route('users.index'))
                ->patch(route('users.update', $target), [
                    'role' => 'manager',
                    'new_password' => $shortPassword,
                ]);

            $response->assertRedirect(route('users.index'));
            $response->assertSessionHasErrors('new_password');

            $target->refresh();
            $this->assertSame('officer', $target->role);
            $this->assertTrue(Hash::check($originalPassword, $target->password));
        }
    }

    public function test_reset_password_accepts_12_character_password_and_replaces_old_password(): void
    {
        $actor = $this->createSyntheticActor();
        $oldPassword = 'OriginalPass12!';
        $newPassword = 'ResetPass12!'; // exactly 12 characters
        $target = User::factory()->create([
            'email' => 'reset@example.test',
            'password' => Hash::make($oldPassword),
            'role' => 'officer',
        ]);

        $response = $this->actingAs($actor)
            ->from(route('users.index'))
            ->patch(route('users.update', $target), [
                'role' => 'manager',
                'new_password' => $newPassword,
            ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHasNoErrors();

        $target->refresh();
        $this->assertSame('manager', $target->role);
        $this->assertFalse(Hash::check($oldPassword, $target->password));
        $this->assertTrue(Hash::check($newPassword, $target->password));
    }

    public function test_updating_role_without_new_password_keeps_existing_password(): void
    {
        $actor = $this->createSyntheticActor();
        $existingPassword = 'ExistingPass12!';
        $target = User::factory()->create([
            'email' => 'roleonly@example.test',
            'password' => Hash::make($existingPassword),
            'role' => 'officer',
        ]);

        $response = $this->actingAs($actor)
            ->from(route('users.index'))
            ->patch(route('users.update', $target), [
                'role' => 'manager',
                'new_password' => '',
            ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHasNoErrors();

        $target->refresh();
        $this->assertSame('manager', $target->role);
        $this->assertTrue(Hash::check($existingPassword, $target->password));
    }

    public function test_login_still_allows_existing_account_with_legacy_short_password(): void
    {
        $legacyUser = User::factory()->create([
            'email' => 'legacy@example.test',
            'password' => Hash::make('short6'),
            'role' => 'officer',
        ]);

        $response = $this->post(route('login.post'), [
            'email' => $legacyUser->email,
            'password' => 'short6',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($legacyUser);
    }
}
