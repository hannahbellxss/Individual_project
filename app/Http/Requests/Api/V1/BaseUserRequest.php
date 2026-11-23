<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

abstract class BaseUserRequest extends FormRequest
{
    public function mappedAttributes(): array
    {
        return Arr::only($this->validated('data.attributes', []), ['name', 'email', 'role', 'password']);
    }

    protected function attributeRules(string $presence, Unique $email): array
    {
        $fields = $presence === 'sometimes' ? ['sometimes', 'required'] : ['required'];

        return [
            'data' => [$presence, 'array'],
            'data.attributes' => [$presence, 'array'],
            'data.attributes.name' => [...$fields, 'string', 'max:255'],
            'data.attributes.email' => [...$fields, 'email', 'max:255', $email],
            'data.attributes.role' => [...$fields, Rule::in(['admin', 'client'])],
            'data.attributes.password' => [...$fields, 'string', 'min:8'],
        ];
    }
}
