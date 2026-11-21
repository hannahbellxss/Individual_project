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

        if (! $this->canCreateForAnyUser()) {
            $rules['data.relationships.user.data.id'][] = Rule::in([$this->user()->getKey()]);
        }

        return $rules;
    }

    private function canCreateForAnyUser(): bool
    {
        $user = $this->user();

        return $user?->role === 'admin' && $user->tokenCan(Abilities::CreateBusinessTransaction);
    }
}
