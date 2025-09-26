<?php

namespace App\Http\Requests\Api\Address;

use App\Http\Requests\Api\BaseFormRequest;

class UpdateAddressRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'address_id' => 'required|exists:addresses,id',
            'type' => 'required|in:home,office,other',
            'postal_code' => 'nullable|string|max:20',
            'address' => 'required|string|max:255',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180'
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => __('messages.api.address.type'),
            'postal_code' => __('messages.api.address.postal_code'),
            'address' => __('messages.api.address.address'),
            'state' => __('messages.api.address.state'),
            'city' => __('messages.api.address.city'),
            'country' => __('messages.api.address.country'),
            'latitude' => __('messages.api.address.latitude'),
            'longitude' => __('messages.api.address.longitude'),
        ];
    }
}
