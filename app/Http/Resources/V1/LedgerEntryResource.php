<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LedgerEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'ledger-entry',
            'id' => $this->id,
            'attributes' => [
                'entryType' => $this->entry_type,
                'amount' => $this->amount,
                'transactionDate' => $this->transaction_date?->toDateString(),
                'description' => $this->when(
                    $request->routeIs('ledger-entries.show'),
                    $this->description
                ),
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'customer' => $this->whenLoaded('customer', fn () => [
                    'data' => [
                        'type' => 'customer',
                        'id' => $this->customer->id,
                    ],
                ]),
                'creator' => $this->whenLoaded('creator', fn () => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->creator->id,
                        'attributes' => [
                            'name' => $this->creator->name,
                        ],
                    ],
                ]),
            ],
            'includes' => [
                'customer' => $this->whenLoaded('customer', fn () => new CustomerResource($this->customer)),
                'creator' => $this->whenLoaded('creator', fn () => new UserResource($this->creator)),
            ],
        ];
    }
}
