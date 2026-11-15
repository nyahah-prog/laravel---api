<?php

namespace App\Http\Requests;

class UpdateAssetRequest extends AssetRequest
{
    public function rules(): array
    {
        $rules = [
            'name' => 'sometimes|required|string|max:255',
            'serial_number' => 'sometimes|required|string|unique:assets,serial_number,' . $this->route('asset')->id,
            'status' => 'sometimes|required|string',
        ];

        // Staff cannot transfer asset ownership
        if ($this->user()->tokenCan('asset:own:update')) {
            $rules['created_by'] = 'prohibited';
        }

        return $rules;
    }
}
