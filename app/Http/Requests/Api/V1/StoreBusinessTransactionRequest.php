<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rule;

/**
 * Validates direct and user-nested business transaction creation requests.
 */
class StoreBusinessTransactionRequest extends BaseBusinessTransactionRequest
{
    public function authorize(): bool
    {
        return $this->canCreateForAnyUser()
            || ($this->user()?->tokenCan(Abilities::CreateOwnBusinessTransaction) ?? false);
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.business-transactions.store')
            && is_array($this->input('data', []))
            && is_array($this->input('data.relationships', []))) {
            $this->merge(['data.relationships.user.data.id' => $this->route('user')->getKey()]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'data' => ['required', 'array'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.transactionType' => ['required', 'string', 'in:income,expense'],
            'data.attributes.amount' => ['required', 'numeric', 'gt:0'],
            'data.attributes.transactionDate' => ['required', 'date'],
            'data.attributes.description' => ['nullable', 'string'],
            'data.relationships.category.data.id' => ['required', 'integer', 'exists:categories,id'],
            'data.relationships.user.data.id' => ['required', 'integer', 'exists:users,id'],
        ];

        $user = $this->user();
        if ($user === null && $this->routeIs('users.business-transactions.store')) {
            unset($rules['data.relationships.user.data.id']);
        }

        if ($user !== null && ! $this->canCreateForAnyUser()) {
            $rules['data.relationships.user.data.id'][] = Rule::in([$user->getKey()]);
        }

        return $rules;
    }

    public function bodyParameters(): array
    {
        $parameters = [
            'data.attributes.transactionType' => ['description' => 'Income or expense.', 'example' => 'expense'],
            'data.attributes.amount' => ['description' => 'A positive transaction amount.', 'example' => 125.50],
            'data.attributes.transactionDate' => ['description' => 'The transaction date in YYYY-MM-DD format.', 'example' => '2026-11-22'],
            'data.attributes.description' => ['description' => 'An optional description.', 'example' => 'Office supplies'],
            'data.relationships.category.data.id' => ['description' => 'The ID of an existing category.', 'example' => 1],
        ];

        if (! $this->routeIs('users.business-transactions.store')) {
            $parameters['data.relationships.user.data.id'] = [
                'description' => 'The ID of the user who owns the transaction.',
                'example' => 1,
            ];
        }

        return $parameters;
    }

    private function canCreateForAnyUser(): bool
    {
        $user = $this->user();

        return $user?->role === 'admin' && $user->tokenCan(Abilities::CreateBusinessTransaction);
    }
}
