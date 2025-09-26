<?php

namespace App\Http\Requests\Api\Profile;

use App\Enums\Status;
use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

class SendOtpRequest extends BaseFormRequest
{
    public function rules()
    {
        return [
            'phone' => [
                'required',
                'string',
                Rule::unique('users', 'phone')
                    ->ignore(auth('user')->user()->id)
                    ->whereNull('deleted_at'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => __('messages.api.profile.phone'),
        ];
    }

    public function messages(): array
    {
        return [
            'phone.unique' => __('messages.api.profile.phone_unique'),
        ];
    }
}
