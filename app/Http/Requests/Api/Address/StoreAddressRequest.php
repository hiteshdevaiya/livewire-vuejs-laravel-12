<?php

namespace App\Http\Requests\Api\Address;

use App\Http\Requests\Api\BaseFormRequest;

class StoreAddressRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:home,office,other',
            'address_name' => 'required_if:type,other|string|max:100',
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
            'address_name' => __('messages.api.address.address_name'),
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
