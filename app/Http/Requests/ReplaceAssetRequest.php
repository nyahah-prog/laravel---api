<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ReplaceAssetRequest extends AssetRequest
{
    public function rules(): array
    {
        $asset = $this->route('asset');

        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string|max:255',
            'data.attributes.serialNumber' => [
                'required',
                'string',
                'max:255',
                Rule::unique('assets', 'serial_number')
                    ->ignore($asset?->id),
            ],
            'data.attributes.status' => 'required|string|max:255',
        ];
    }
}