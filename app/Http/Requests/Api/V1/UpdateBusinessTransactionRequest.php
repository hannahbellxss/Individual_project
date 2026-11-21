<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates partial business transaction updates.
 */
class UpdateBusinessTransactionRequest extends BaseBusinessTransactionRequest
{
    public function authorize(): bool
    {
        return $this->canUpdateForAnyUser()
            || ($this->user()?->tokenCan(Abilities::UpdateOwnBusinessTransaction) ?? false);
    }

    public function rules(): array
    {
        $rules = [
            'data' => ['sometimes', 'array'],
            'data.attributes' => ['sometimes', 'array'],
            'data.attributes.transactionType' => ['sometimes', 'string', 'in:income,expense'],
            'data.attributes.amount' => ['sometimes', 'numeric', 'gt:0'],
            'data.attributes.transactionDate' => ['sometimes', 'date'],
            'data.attributes.description' => ['sometimes', 'nullable', 'string'],
            'data.relationships' => ['sometimes', 'array'],
            'data.relationships.category.data.id' => ['sometimes', 'integer', 'exists:categories,id'],
            'data.relationships.user.data.id' => ['sometimes', 'integer', 'exists:users,id'],
        ];

        if (! $this->canUpdateForAnyUser()) {
            unset($rules['data.relationships.user.data.id']);
            $rules['data.relationships.user'] = ['missing'];
        }

        return $rules;
    }

    private function canUpdateForAnyUser(): bool
    {
        $user = $this->user();

        return $user?->role === 'admin' && $user->tokenCan(Abilities::UpdateBusinessTransaction);
    }
}
