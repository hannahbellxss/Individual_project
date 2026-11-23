<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class ReplaceUserRequest extends BaseUserRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('replace', $this->route('user')) ?? false;
    }

    public function rules(): array
    {
        return $this->attributeRules('required', Rule::unique('users', 'email')->ignore($this->route('user')));
    }
}
