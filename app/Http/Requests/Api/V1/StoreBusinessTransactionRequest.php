<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates direct and user-nested business transaction creation requests.
 */
class StoreBusinessTransactionRequest extends BaseBusinessTransactionRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tokenCan(Abilities::CreateBusinessTransaction) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.business-transactions.store')) {
            $this->merge([
                'data' => array_merge($this->input('data', []), [
                    'relationships' => array_merge(
                        $this->input('data.relationships', []),
                        [
                            'user' => [
                                'data' => [
                                    'id' => $this->route('user')->getKey(),
                                ],
                            ],
                        ]
                    ),
                ]),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.transactionType' => ['required', 'string', 'in:income,expense'],
            'data.attributes.amount' => ['required', 'numeric', 'gt:0'],
            'data.attributes.transactionDate' => ['required', 'date'],
            'data.attributes.description' => ['nullable', 'string'],
            'data.relationships.category.data.id' => ['required', 'integer', 'exists:categories,id'],
            'data.relationships.user.data.id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
