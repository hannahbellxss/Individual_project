<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared request behavior for creating and updating transactions.
 */
class BaseBusinessTransactionRequest extends FormRequest
{
    /**
     * Convert the JSON:API-style payload to database column names.
     *
     * Only values present in the request are returned, which keeps PATCH
     * requests from overwriting columns that were not sent.
     */
    public function mappedAttributes(array $otherAttributes = []): array
    {
        $attributeMap = array_merge([
            'data.attributes.transactionType' => 'type',
            'data.attributes.amount' => 'amount',
            'data.attributes.transactionDate' => 'transaction_date',
            'data.attributes.description' => 'description',
            'data.relationships.category.data.id' => 'category_id',
            'data.relationships.user.data.id' => 'user_id',
        ], $otherAttributes);

        $attributes = [];

        foreach ($attributeMap as $key => $attribute) {
            if ($this->has($key)) {
                $attributes[$attribute] = $this->input($key);
            }
        }

        return $attributes;
    }

    public function messages(): array
    {
        return [
            'data.attributes.transactionType.in' => 'The transaction type must be income or expense.',
        ];
    }
}
