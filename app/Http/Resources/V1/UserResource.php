<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => $this->id,
            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                'isManager' => $this->role === 'admin',
                'role' => $this->role,
                'emailVerifiedAt' => $this->when(
                    $request->routeIs('users.show'),
                    $this->email_verified_at
                ),
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'customer' => $this->whenLoaded('customer', fn () => [
                    'data' => $this->customer === null ? null : [
                        'type' => 'customer',
                        'id' => $this->customer->id,
                    ],
                ]),
                'createdLedgerEntries' => $this->whenLoaded('createdLedgerEntries', fn () => LedgerEntryResource::collection($this->createdLedgerEntries)
                ),
                'businessTransactions' => $this->whenLoaded('businessTransactions', fn () => BusinessTransactionResource::collection($this->businessTransactions)
                ),
            ],
            'includes' => [
                'customer' => $this->whenLoaded('customer', fn () => new CustomerResource($this->customer)),
                'createdLedgerEntries' => $this->whenLoaded(
                    'createdLedgerEntries',
                    fn () => LedgerEntryResource::collection($this->createdLedgerEntries)
                ),
                'businessTransactions' => $this->whenLoaded(
                    'businessTransactions',
                    fn () => BusinessTransactionResource::collection($this->businessTransactions)
                ),
            ],
        ];
    }
}
