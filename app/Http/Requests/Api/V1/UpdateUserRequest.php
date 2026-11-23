<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class UpdateUserRequest extends BaseUserRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('user')) ?? false;
    }

    public function rules(): array
    {
        return $this->attributeRules('sometimes', Rule::unique('users', 'email')->ignore($this->route('user')));
    }
}
