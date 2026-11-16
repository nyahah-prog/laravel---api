<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class ReplaceUserRequest extends BaseUserRequest
{
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string|max:255',
            'data.attributes.email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'data.attributes.password' => 'required|string|min:8',
            'data.attributes.isManager' => 'required|boolean',
        ];
    }
}
