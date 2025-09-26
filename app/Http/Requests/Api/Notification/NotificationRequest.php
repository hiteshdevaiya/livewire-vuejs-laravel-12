<?php

namespace App\Http\Requests\Api\Notification;

use App\Http\Requests\Api\BaseFormRequest;

class NotificationRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'id' => ['required', 'exists:notifications,id'],
        ];
    }
}
