<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateAssetRequest extends AssetRequest
{
    public function rules(): array
    {
        $rules = [
            'name' => 'sometimes|required|string|max:255',
            'serial_number' => [
                'sometimes',
                'required',
                'string',
                Rule::unique('assets', 'serial_number')
                    ->ignore($this->route('asset')->id),
            ],
            'status' => 'sometimes|required|string',

            // Users cannot change the creator by default.
            'created_by' => 'prohibited',
        ];

        // Only users with asset:update can assign another creator.
        if ($this->user()->tokenCan('asset:update')) {
            $rules['created_by'] = [
                'sometimes',
                'integer',
                Rule::exists('users', 'id'),
            ];
        }

        return $rules;
    }
}