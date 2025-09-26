<?php

namespace App\Http\Requests\Api\Address;

use App\Http\Requests\Api\BaseFormRequest;
class DefaultAddressRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'id' => 'required|exists:addresses,id',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }

    public function attributes(): array
    {
        return [
            'id' => __('messages.api.address.address_id'),
        ];
    }
}
