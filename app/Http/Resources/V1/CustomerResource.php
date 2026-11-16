<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'customer',
            'id' => $this->id,
            'attributes' => [
                'contactNumber' => $this->contact_number,
                'address' => $this->when(
                    $request->routeIs('customers.show'),
                    $this->address
                ),
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'user' => $this->whenLoaded('user', fn () => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user->id,
                        'attributes' => [
                            'name' => $this->user->name,
                            'email' => $this->user->email,
                        ],
                    ],
                ]),
                'ledgerEntries' => $this->whenLoaded('ledgerEntries', fn () => LedgerEntryResource::collection($this->ledgerEntries)
                ),
            ],
            'includes' => [
                'user' => $this->whenLoaded('user', fn () => new UserResource($this->user)),
                'ledgerEntries' => $this->whenLoaded(
                    'ledgerEntries',
                    fn () => LedgerEntryResource::collection($this->ledgerEntries)
                ),
            ],
        ];
    }
}
