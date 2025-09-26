<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

class VerifyOtpRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'phone' => [
                'required',
                'string',
            ],
            'otp' => 'required|numeric',
            'otp_id' => 'required',
            'device_type' => 'required|in:ios,android',
            'device_token' => 'required',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => __('messages.api.auth.phone'),
            'device_type' => __('messages.api.auth.device_type'),
            'device_token' => __('messages.api.auth.device_token'),
            'otp' => __('messages.api.auth.otp'),
            'otp_id' => __('messages.api.auth.otp_id'),
        ];
    }
}
