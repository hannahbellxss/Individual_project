<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates partial business transaction updates.
 */
class UpdateBusinessTransactionRequest extends BaseBusinessTransactionRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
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
    }
}
