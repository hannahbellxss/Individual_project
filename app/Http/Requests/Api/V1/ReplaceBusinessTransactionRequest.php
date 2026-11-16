<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates a complete replacement of a business transaction.
 */
class ReplaceBusinessTransactionRequest extends BaseBusinessTransactionRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.transactionType' => ['required', 'string', 'in:income,expense'],
            'data.attributes.amount' => ['required', 'numeric', 'gt:0'],
            'data.attributes.transactionDate' => ['required', 'date'],
            'data.attributes.description' => ['required', 'nullable', 'string'],
            'data.relationships' => ['required', 'array'],
            'data.relationships.category.data.id' => ['required', 'integer', 'exists:categories,id'],
            'data.relationships.user.data.id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
