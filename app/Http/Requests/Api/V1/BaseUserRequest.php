<?php

namespace App\Http\Requests\Api\V1;
use Illuminate\Foundation\Http\FormRequest;

class BaseUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [];
    }

    public function mappedAttributes(): array
    {
        $attributes = [
            'name' => $this->input('data.attributes.name'),
            'email' => $this->input('data.attributes.email'),
            'is_manager' => $this->input('data.attributes.isManager'),
        ];

        $password = $this->input('data.attributes.password');

        if ($password !== null) {
            $attributes['password'] = bcrypt($password);
        }

        return array_filter(
            $attributes,
            fn ($value) => $value !== null
        );
    }
}
