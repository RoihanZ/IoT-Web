<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeviceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'serial' => $this->serial_number,
            'status' => $this->status,
            'ph_calibration' => $this->calibration_ph,
            'last_seen_human' => $this->last_seen ? $this->last_seen->diffForHumans() : 'Never',
            'pond' => [
                'name' => $this->pond->name,
                'owner' => $this->pond->owner->name,
            ],
        ];
    }
}
