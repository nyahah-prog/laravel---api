<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function mappedAttributes(): array
    {
        return [
            'name' => $this->input('data.attributes.name'),
            'serial_number' => $this->input('data.attributes.serialNumber'),
            'status' => $this->input('data.attributes.status'),
        ];
    }
}
