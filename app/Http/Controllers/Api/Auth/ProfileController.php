<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Profile\EditProfileRequest;
use App\Http\Requests\Api\Profile\SendOtpRequest;
use App\Http\Requests\Api\Profile\UpdateLocaleRequest;
use App\Http\Requests\Api\Profile\VerifyOtpRequest;
use App\Http\Resources\Api\UserResource;
use App\Interfaces\SmsGatewayInterface;
use App\Services\Api\UserService;

class ProfileController extends Controller
{

    public function __construct(protected SmsGatewayInterface $smsGateway, private UserService $userService) {}

    /**
     *  returns the current user details
     */
    public function me()
    {
        $user = request()->user();

        return (new UserResource($user))->additional([
            'status' => true,
            'message' => __('messages.api.profile.get'),
        ]);
    }

    /**
     *  updates the user profile
     */
    public function update(EditProfileRequest $request)
    {
        $result = $this->userService->update($request->validated());
        $user = $result['user'];
        $wasNameEmpty = $result['wasNameEmpty'];

        if ($request->remove_profile_picture == 1) {
            $user->clearMediaCollection('user/profile-picture');
        }

        if ($request->filled('profile_picture')) {
            try {
                $user->clearMediaCollection('user/profile-picture');
                $user->addMediaFromUrl($request->profile_picture)->toMediaCollection('user/profile-picture');
            } catch (\Exception $e) {

            }
        }

        $message = $wasNameEmpty
                ? __('messages.api.profile.profile_save')
                : __('messages.api.profile.updated');

        return (new UserResource($user))->additional([
            'status' => true,
            'message' => $message
        ]);
    }

    /**
     *  deletes the user account
     */
    public function deleteAccount()
    {
        $this->userService->delete(request()->reason);

        return response()->json([
            'status' => true,
            'message' => __('messages.api.profile.account_deleted')
        ]);
    }

    /**
     * updates the user locale
     */
    public function updateLocale(UpdateLocaleRequest $request)
    {
        $this->userService->changeLocale($request->accept_language);

        return response()->json([
            'status' => true,
            'message' => __('messages.api.profile.locale_updated')
        ]);
    }

        /**
     *  used to send otp
     */
    public function sendMobileOtp(SendOtpRequest $request)
    {
        $responseDetails = $this->smsGateway->sendOtp(config('constant.default_country_code'), $request->phone, '1111');

        if ($responseDetails['status']) {
            return response()->json([
                'status' => true,
                'message' => __('messages.api.profile.otp_sent'),
                'data' => [
                    'id' => $responseDetails['data']['id'],
                    'otp' => $responseDetails['data']['otp'],
                ]
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => $responseDetails['response']
            ]);
        }
    }

    /**
     *  otp verification
     */
    public function verifyMobileOtp(VerifyOtpRequest $request)
    {
        $responseDetails = $this->smsGateway->verifyOtp(config('constant.default_country_code'), $request->phone, $request->otp_id, $request->otp);

        return response()->json([
            'status' => $responseDetails['status'] ? true : false,
            'message' => $responseDetails['status'] ? __('messages.api.profile.otp_verified') : $responseDetails['message']
        ]);
    }
}
