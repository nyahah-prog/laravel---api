<?php

namespace App\Http\Requests;

class StoreAssetRequest extends AssetRequest
{
    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string|max:255',
            'data.attributes.serialNumber' => 'required|string|max:255|unique:assets,serial_number',
            'data.attributes.status' => 'required|string|max:255',
        ];
    }
}
