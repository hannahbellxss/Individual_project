<?php

namespace Tests\Feature\Api\V1;

use App\Models\BusinessTransaction;
use App\Models\User;
use App\Permissions\V1\Abilities;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_user_with_a_hashed_password_and_unique_email(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), [Abilities::CreateUser]);
        $payload = $this->userPayload('manager@example.com');

        $this->postJson(route('users.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.attributes.isManager', true)
            ->assertJsonMissingPath('data.attributes.password');

        $this->postJson(route('users.store'), $payload)
            ->assertUnprocessable()
            ->assertJsonFragment(['status' => 422, 'source' => 'data.attributes.email']);

        $user = User::where('email', 'manager@example.com')->sole();
        $this->assertTrue(Hash::check('new-password', $user->password));
    }

    public function test_replace_requires_all_fields_and_accepts_the_users_existing_email(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), [Abilities::ReplaceUser]);
        $user = User::factory()->client()->create();

        $this->putJson(route('users.replace', $user), ['data' => ['attributes' => ['name' => 'New Name']]])
            ->assertUnprocessable()
            ->assertJsonFragment(['status' => 422, 'source' => 'data.attributes.email'])
            ->assertJsonFragment(['status' => 422, 'source' => 'data.attributes.password'])
            ->assertJsonFragment(['status' => 422, 'source' => 'data.attributes.role']);

        $this->putJson(route('users.replace', $user), $this->userPayload($user->email))
            ->assertOk()
            ->assertJsonPath('data.attributes.isManager', true);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => $user->email, 'role' => 'admin']);
    }

    public function test_patch_updates_supplied_fields_and_rejects_another_users_email(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin, [Abilities::UpdateUser]);
        $user = User::factory()->client()->create();

        $this->patchJson(route('users.update', $user), ['data' => ['attributes' => ['email' => $admin->email]]])
            ->assertUnprocessable()
            ->assertJsonFragment(['status' => 422, 'source' => 'data.attributes.email']);

        $this->patchJson(route('users.update', $user), ['data' => ['attributes' => ['name' => 'New Name']]])
            ->assertOk()
            ->assertJsonPath('data.attributes.isManager', false);

        $this->assertDatabaseHas('users', [
            'id' => $user->id, 'name' => 'New Name', 'email' => $user->email, 'password' => $user->password,
        ]);
    }

    public function test_patch_returns_403_without_the_required_admin_role_and_ability(): void
    {
        $user = User::factory()->client()->create();
        Sanctum::actingAs($user, [Abilities::UpdateUser]);

        $this->patchJson(route('users.update', $user), [])->assertForbidden();

        Sanctum::actingAs(User::factory()->admin()->create(), [Abilities::CreateUser]);
        $this->patchJson(route('users.update', $user), [])->assertForbidden();
    }

    public function test_delete_removes_a_user_and_their_tokens(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), [Abilities::ManageUsers]);
        $user = User::factory()->client()->create();
        $token = $user->createToken('test')->accessToken;

        $this->deleteJson(route('users.destroy', $user))->assertOk();

        $this->assertModelMissing($user);
        $this->assertModelMissing($token);
    }

    public function test_delete_returns_409_for_a_user_with_linked_transactions(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create(), [Abilities::DeleteUser]);
        $user = User::factory()->client()->create();
        $transaction = BusinessTransaction::factory()->for($user)->create();

        $this->deleteJson(route('users.destroy', $user))->assertConflict();

        $this->assertModelExists($user);
        $this->assertModelExists($transaction);
    }

    private function userPayload(string $email): array
    {
        return ['data' => ['attributes' => [
            'name' => 'New Manager',
            'email' => $email,
            'role' => 'admin',
            'password' => 'new-password',
        ]]];
    }
}
