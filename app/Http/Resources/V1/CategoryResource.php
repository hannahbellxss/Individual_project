<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'category',
            'id' => $this->id,
            'attributes' => [
                'name' => $this->name,
                'transactionType' => $this->transaction_type,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'includes' => [
                'businessTransactions' => $this->whenLoaded(
                    'businessTransactions',
                    fn () => BusinessTransactionResource::collection($this->businessTransactions)
                ),
            ],
        ];
    }
}
