<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class UpdateUserRequest extends BaseUserRequest
{
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'data' => 'sometimes|required|array',
            'data.attributes' => 'sometimes|required|array',
            'data.attributes.name' => 'sometimes|required|string|max:255',
            'data.attributes.email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'data.attributes.password' => 'sometimes|required|string|min:8',
            'data.attributes.isManager' => 'sometimes|required|boolean',
        ];
    }
}
