<?php

namespace App\Http\Requests\Api\Profile;

use App\Http\Requests\Api\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateLocaleRequest extends BaseFormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'accept_language' => $this->header('Accept-Language'),
        ]);
    }

    public function rules(): array
    {
        $allowedLocales = array_keys(config('constant.locale', []));

        return [
            'accept_language' => ['required', Rule::in($allowedLocales)],
        ];
    }
}
