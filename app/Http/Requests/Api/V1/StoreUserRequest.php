<?php

namespace App\Http\Requests\Api\V1;

use App\Models\User;
use Illuminate\Validation\Rule;

class StoreUserRequest extends BaseUserRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('store', User::class) ?? false;
    }

    public function rules(): array
    {
        return $this->attributeRules('required', Rule::unique('users', 'email'));
    }
}
