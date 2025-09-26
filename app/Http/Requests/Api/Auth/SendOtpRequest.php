<?php

namespace App\Http\Requests\Api\Auth;

use App\Enums\Status;
use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

class SendOtpRequest extends BaseFormRequest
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
                function ($attribute, $value, $fail) {
                    $user = \App\Models\User::where('phone', $value)->where('status', Status::INACTIVE->value)->latest('id')->first();

                    if ($user) {
                        $fail(__('messages.api.auth.account_inactive'));
                    }
                },
            ]
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => __('messages.api.auth.phone'),
        ];
    }

    public function messages(): array
    {
        return [
            'phone.unique' => __('messages.api.auth.phone_unique'),
        ];
    }
}
