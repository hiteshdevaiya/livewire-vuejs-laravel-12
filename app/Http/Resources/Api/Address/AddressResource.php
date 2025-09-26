<?php

namespace App\Http\Resources\Api\Address;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'address_name' => $this->address_name,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'state' => $this->state,
            'city' => $this->city,
            'country' => $this->country,
            'type' => $this->type,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_default' => $this->is_default,
        ];
    }
}
