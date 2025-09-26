<?php

namespace App\SmsGateway;

use Exception;
use Twilio\Rest\Client;
use App\Mail\OtpVerifyEmail;
use App\Models\MobileVerification;
use Illuminate\Support\Facades\Mail;
use App\Interfaces\SmsGatewayInterface;

class TwilioSmsGateway implements SmsGatewayInterface
{
    protected $twilioAccountSid, $twilioToken, $twilioFromNumber, $twilioTwilioVerifiedSid, $countryCode, $otpSendEmailTo, $env;

    public function __construct()
    {

        $this->twilioAccountSid = config('services.twilio.sid');
        $this->twilioToken = config('services.twilio.token');
        $this->twilioFromNumber = config('services.twilio.from');
        $this->twilioTwilioVerifiedSid = config('services.twilio.verify_sid');
        $this->countryCode = config('services.twilio.country_code');
        // $this->otpSendEmailTo = config('constant.otp_send_email_to');

        $this->env = false;
        if (config('app.env') == 'local' || config('app.env') == 'development') {
            $this->env = true;
        }
    }

    public function sendOtp($country_code, $recipient, $otp)
    {
        if ($this->env) {
            //Mail::to($this->otpSendEmailTo)->send(new OtpVerifyEmail($otp));
            // MobileVerification finder number exists or not if not then create new one

            $phoneNumber = $country_code . $recipient;
            MobileVerification::updateOrCreate(
                ['phone' => $phoneNumber],
                ['otp' => $otp]
            );
            return [
                'status' => true,
                'message' => __('messages.api.twilio.otp_sent', ['type' => 'phone number']),
                'data' => [
                    'recipient' => $phoneNumber,
                    'otp' => $otp
                ]
            ];
        }
        $recipient = $country_code . $recipient;
        $twilio = new Client($this->twilioAccountSid, $this->twilioToken);
        try {
            $message = $twilio->verify->v2->services($this->twilioTwilioVerifiedSid)->verifications->create(
                $recipient,
                "sms",
                [
                    "custom_code" => $otp,
                    //'custom_friendly_name' => env('APP_NAME')
                ]
            );
            $status = true;
            $response = $message;
        } catch (Exception $e) {
            $status = false;
            $response = $e->getMessage();
        }
        return [
            'status' => $status,
            'response' => $response
        ];
    }

    /**
     * otp verification
     */
    public function verifyOtp($country_code, $recipient, $otp)
    {
        if ($this->env) {

            // MobileVerification finder number exists or not if not then create new one
            $recipient = $country_code . $recipient;
            $mobileVerification = MobileVerification::where('phone', $recipient)->where('otp', $otp)->first();

            if ($mobileVerification) {
                // check otp expired 300 seconds
                $otpExpired = $mobileVerification->updated_at->addSeconds(300)->isPast();
                if ($otpExpired) {
                    return [
                        'status' => false,
                        'response' => __('messages.api.twilio.otp_expired')
                    ];
                }

                MobileVerification::where('phone', $recipient)->delete();

                return [
                    'status' => true,
                    'response' => __('messages.api.twilio.otp_verified')
                ];
            } else {
                return [
                    'status' => false,
                    'response' => __('messages.api.twilio.otp_verification_failed')
                ];
            }
        }

        $recipient = $country_code . $recipient;
        $twilio = new Client($this->twilioAccountSid, $this->twilioToken);
        try {
            $verification = $twilio->verify->v2->services($this->twilioTwilioVerifiedSid)->verificationChecks->create(
                array(
                    'to' => $recipient,
                    'code' => $otp
                )
            );

            if ($verification->valid) {
                return [
                    'status' => true,
                    'response' => __('messages.api.twilio.otp_verified')
                ];
            } else {
                return [
                    'status' => false,
                    'response' => __('messages.api.twilio.otp_verification_failed')
                ];
            }
        } catch (Exception $e) {
            return [
                'status' => false,
                'response' => $e->getMessage()
            ];
        }
    }

    /**
     * return twilio balance
     */
    public function getBalance()
    {
        // if ($this->env) {
        //     return 0;
        // }
        $twilio = new Client($this->twilioAccountSid, $this->twilioToken);
        $balance = $twilio->api->v2010->accounts($this->twilioAccountSid)->balance->fetch();
        return $balance->balance;
    }

    /**
     * return the used balance
     */
    public function getUsedBalance()
    {
        if ($this->env) {
            return 0;
        }
        $twilio = new Client($this->twilioAccountSid, $this->twilioToken);
        $balance = $twilio->api->v2010->accounts($this->twilioAccountSid)->usage->records->read(
            array(
                "category" => "sms",
                "startDate" => "2024-01-31",
                "endDate" => date('Y-m-d')
            )
        );
        return $balance;
    }

    public function sendMessage($country_code, $recipient, $link)
    {
        $phoneNumber = $country_code . $recipient;
        if ($this->env) {
            return [
                'status' => false,
                'response' => "this feature is not supported in your environment"
            ];
        }

        $twilio = new Client($this->twilioAccountSid, $this->twilioToken);
        $message = "link to forgot your password " . $link;
        $twilioPhoneNumber = config('twilio.phone'); // Your Twilio phone number
        try {
            $twilio->messages->create($phoneNumber, [
                'from' => $twilioPhoneNumber,
                'body' => $message,
            ]);
            return [
                'status' => true,
                'response' => __('messages.Message sent successfully')
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'response' => $e->getMessage()
            ];
        }
    }
}
