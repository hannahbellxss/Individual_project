<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessTransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'business-transaction',
            'id' => $this->id,
            'attributes' => [
                'transactionType' => $this->type,
                'amount' => $this->amount,
                'transactionDate' => $this->transaction_date?->toDateString(),
                'description' => $this->when(
                    $request->routeIs('business-transactions.show'),
                    $this->description
                ),
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'category' => $this->whenLoaded('category', fn () => [
                    'data' => [
                        'type' => 'category',
                        'id' => $this->category->id,
                        'attributes' => [
                            'name' => $this->category->name,
                            'transactionType' => $this->category->transaction_type,
                        ],
                    ],
                ]),
                'user' => $this->whenLoaded('user', fn () => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user->id,
                        'attributes' => [
                            'name' => $this->user->name,
                        ],
                    ],
                ]),
            ],
            'includes' => [
                'category' => $this->whenLoaded('category', fn () => new CategoryResource($this->category)),
                'user' => $this->whenLoaded('user', fn () => new UserResource($this->user)),
            ],
        ];
    }
}
