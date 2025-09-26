<?php

namespace App\Services\Api;

use App\Interfaces\SmsGatewayInterface;

class UserService
{
    protected $smsGateway;

    public function __construct(SmsGatewayInterface $smsGateway)
    {
        $this->smsGateway = $smsGateway;
    }

    public function create($request) {
        //
    }

    public function update($request)
    {
        $user = request()->user();

        $wasNameEmpty = empty($user->name);

        $user->name = $request['name'];
        $user->phone = $request['phone'];
        $user->phone_verified_at = now();
        $user->save();

        return compact('user', 'wasNameEmpty');
    }

    public function delete($reason = null)
    {
        $user = request()->user();
        if ($reason) {
            $user->reason = $reason;
            $user->save();
        }
        $user->delete();
    }

    public function changeLocale($locale)
    {
        $user = request()->user();
        $user->locale = $locale;
        $user->save();
    }
}
