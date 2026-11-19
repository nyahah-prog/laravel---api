<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreAssetRequest extends AssetRequest
{
    public function rules(): array
    {
        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string|max:255',
            'data.attributes.serialNumber' => 'required|string|max:255|unique:assets,serial_number',
            'data.attributes.status' => 'required|string|max:255',
        ];

        $user = $this->user();

        if ($user !== null) {
            $rules['data.attributes.createdBy'] = [
                'sometimes',
                Rule::in([$user->id]),
            ];

            if ($user->tokenCan('asset:create')) {
                $rules['data.attributes.createdBy'] = [
                    'sometimes',
                    'integer',
                    Rule::exists('users', 'id'),
                ];
            }
        }

        return $rules;
    }
}
