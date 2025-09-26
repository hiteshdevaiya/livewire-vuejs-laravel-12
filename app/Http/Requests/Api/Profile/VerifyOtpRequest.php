<?php

namespace App\Http\Requests\Api\Profile;

use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

class VerifyOtpRequest extends BaseFormRequest
{
    public function rules()
    {
        return [
            'phone' => [
                'required',
                'string',
            ],
            'otp' => 'required|numeric',
            'otp_id' => 'required',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => __('messages.api.profile.phone'),
            'otp' => __('messages.api.profile.otp'),
            'otp_id' => __('messages.api.profile.otp_id'),
        ];
    }
}
