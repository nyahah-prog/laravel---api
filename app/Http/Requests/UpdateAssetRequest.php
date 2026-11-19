<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateAssetRequest extends AssetRequest
{
    public function rules(): array
    {
        $asset = $this->route('asset');

        $rules = [
            'name' => 'sometimes|required|string|max:255',
            'serial_number' => [
                'sometimes',
                'required',
                'string',
                Rule::unique('assets', 'serial_number')
                    ->ignore($asset?->id),
            ],
            'status' => 'sometimes|required|string',
            'created_by' => 'prohibited',
        ];

        $user = $this->user();

        if ($user !== null && $user->tokenCan('asset:update')) {
            $rules['created_by'] = [
                'sometimes',
                'integer',
                Rule::exists('users', 'id'),
            ];
        }

        return $rules;
    }
}
