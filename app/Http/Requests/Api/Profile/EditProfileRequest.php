<?php

namespace App\Http\Requests\Api\Profile;

use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

class EditProfileRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                Rule::unique('users', 'phone')
                    ->ignore(request()->user()?->id)
                    ->whereNull('deleted_at'),
            ],
            'profile_picture' => "nullable|url",
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('messages.api.profile.name'),
            'phone' => __('messages.api.profile.phone'),
            'profile_picture' => __('messages.api.profile.profile_picture'),
        ];
    }

    public function messages(): array
    {
        return [
            'phone.unique' => __('messages.api.profile.phone_unique'),
        ];
    }
}
