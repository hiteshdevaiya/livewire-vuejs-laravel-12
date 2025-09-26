<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\SendOtpRequest;
use App\Http\Requests\Api\Auth\VerifyOtpRequest;
use App\Http\Resources\Api\UserResource;
use App\Interfaces\SmsGatewayInterface;
use App\Models\AppMenuLink;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function __construct(protected SmsGatewayInterface $smsGateway) {}

    /**
     *  used to send otp
     */
    public function sendMobileOtp(SendOtpRequest $request)
    {
        $responseDetails = $this->smsGateway->sendOtp(config('constant.default_country_code'), $request->phone, '1111');
        if ($responseDetails['status']) {
            return response()->json([
                'status' => true,
                'message' => __('messages.api.auth.otp_sent'),
                'data' => [
                    'id' => $responseDetails['data']['id'],
                    'otp' => $responseDetails['data']['otp'],
                ]
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => $responseDetails['message']
            ]);
        }
    }

    /**
     *  otp verification
     */
    public function verifyMobileOtp(VerifyOtpRequest $request)
    {
        $responseDetails = $this->smsGateway->verifyOtp(config('constant.default_country_code'), $request->phone, $request->otp_id, $request->otp);

        return DB::transaction(function () use ($responseDetails, $request) {
            if ($responseDetails['status']) {

                $existingUser = User::where('phone', $request->phone)
                    ->where('country_code', config('constant.default_country_code'))
                    ->first();

                $oldDeviceToken = $existingUser->device_token ?? null;

                $user = User::updateOrCreate(
                    [
                        'phone' => $request->phone,
                        'country_code' => config('constant.default_country_code'),
                    ],
                    [
                        'device_type' => $request->device_type,
                        'device_token' => $request->device_token,
                        'locale' => $request->header('Accept-Language', config('app.locale')),
                        'phone_verfied_at' => now(),
                    ]
                );

                $user->logOutCurrentDevice($oldDeviceToken);
                $token = $user->generateToken();
                $user->refresh();
                $user->access_token = $token;

                $message = $user->wasRecentlyCreated
                    ? __('messages.api.auth.account_created')
                    : __('messages.api.auth.logged_in');

                return (new UserResource($user))->additional([
                    'status' => true,
                    'message' => $message
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => $responseDetails['message']
                ]);
            }
        });
    }

    /**
     *  logs user out
     */
    public function logOut()
    {
        $user = request()->user();
        $user->device_token = null;
        $user->update();

        $user->makeJwtInvalidToken();
        Auth::guard('user')->logout();

        return response()->json([
            'status' => true,
            'message' => __('messages.api.auth.logged_out')
        ]);
    }

    /**
     *  get cms page content
     */
    public function cms($slug)
    {
        $link = AppMenuLink::where('name', $slug)->first();

        return response()->json([
            'status' => true,
            'message' => __('messages.api.cms.page_get'),
            'data' => [
                'title' => $link?->show_name,
                'content' => $link?->value
            ]
        ]);
    }
}
