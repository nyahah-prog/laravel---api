<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'serial_number' => $this->serial_number,
            'status' => $this->status,

            'created_at' => $this->when(
                $request->boolean('include_timestamps'),
                $this->created_at?->toIso8601String()
            ),

            'updated_at' => $this->when(
                $request->boolean('include_timestamps'),
                $this->updated_at?->toIso8601String()
            ),
        ];
    }
}