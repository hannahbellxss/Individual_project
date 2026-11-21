<?php

namespace Tests\Feature\Api\V1;

use App\Models\BusinessTransaction;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BusinessTransactionOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_a_transaction_for_their_own_account(): void
    {
        $client = User::factory()->client()->create();
        $category = Category::factory()->income()->create();
        Sanctum::actingAs($client, $client->getAbilities());

        $this->postJson(route('business-transactions.store'), $this->transactionPayload($category, $client))
            ->assertCreated();

        $this->assertDatabaseHas('business_transactions', ['user_id' => $client->id, 'category_id' => $category->id]);
    }

    public function test_client_gets_422_when_creating_for_another_account(): void
    {
        $client = User::factory()->client()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->income()->create();
        Sanctum::actingAs($client, $client->getAbilities());

        $this->postJson(route('business-transactions.store'), $this->transactionPayload($category, $otherUser))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('data.relationships.user.data.id');

        $this->assertDatabaseCount('business_transactions', 0);
    }

    public function test_nested_create_uses_the_user_from_the_url(): void
    {
        $client = User::factory()->client()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->income()->create();
        Sanctum::actingAs($client, $client->getAbilities());

        $this->postJson(route('users.business-transactions.store', $otherUser), $this->transactionPayload($category, $client))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('data.relationships.user.data.id');

        $this->postJson(route('users.business-transactions.store', $client), $this->transactionPayload($category, $otherUser))
            ->assertCreated();

        $this->assertDatabaseCount('business_transactions', 1);
        $this->assertDatabaseHas('business_transactions', ['user_id' => $client->id]);
    }

    public function test_client_can_patch_their_own_transaction_without_changing_the_owner(): void
    {
        $client = User::factory()->client()->create();
        $transaction = BusinessTransaction::factory()->for($client)->create();
        Sanctum::actingAs($client, $client->getAbilities());

        $this->patchJson(route('business-transactions.update', $transaction), [
            'data' => ['attributes' => ['description' => 'Updated by owner']],
        ])->assertOk();

        $this->assertDatabaseHas('business_transactions', [
            'id' => $transaction->id, 'user_id' => $client->id, 'description' => 'Updated by owner',
        ]);
    }

    public function test_client_gets_422_when_sending_the_owner_field_on_patch(): void
    {
        $client = User::factory()->client()->create();
        $transaction = BusinessTransaction::factory()->for($client)->create();
        Sanctum::actingAs($client, $client->getAbilities());

        $this->patchJson(route('business-transactions.update', $transaction), [
            'data' => ['relationships' => ['user' => null]],
        ])->assertUnprocessable()->assertJsonValidationErrors('data.relationships.user');

        $this->assertDatabaseHas('business_transactions', ['id' => $transaction->id, 'user_id' => $client->id]);
    }

    public function test_client_gets_403_when_patching_another_users_transaction(): void
    {
        $client = User::factory()->client()->create();
        $transaction = BusinessTransaction::factory()->create(['description' => 'Original']);
        Sanctum::actingAs($client, $client->getAbilities());

        $this->patchJson(route('business-transactions.update', $transaction), [
            'data' => ['attributes' => ['description' => 'Unauthorized change']],
        ])->assertForbidden();

        $this->assertDatabaseHas('business_transactions', ['id' => $transaction->id, 'description' => 'Original']);
    }

    public function test_admin_can_reassign_a_transaction_on_patch(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->client()->create();
        $transaction = BusinessTransaction::factory()->for($admin)->create();
        Sanctum::actingAs($admin, $admin->getAbilities());

        $this->patchJson(route('business-transactions.update', $transaction), [
            'data' => ['relationships' => ['user' => ['data' => ['id' => $client->id]]]],
        ])->assertOk();

        $this->assertDatabaseHas('business_transactions', ['id' => $transaction->id, 'user_id' => $client->id]);
    }

    private function transactionPayload(Category $category, User $owner): array
    {
        return [
            'data' => [
                'attributes' => ['transactionType' => 'income', 'amount' => 150, 'transactionDate' => '2026-11-21'],
                'relationships' => [
                    'category' => ['data' => ['id' => $category->id]],
                    'user' => ['data' => ['id' => $owner->id]],
                ],
            ],
        ];
    }
}
