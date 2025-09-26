<?php

namespace App\Interfaces;

interface SmsGatewayInterface {

    /**
     *  send otp for mobile number
     */
    public function sendOtp($country_code, $recipient, $otp);

    /**
     *   otp verification
     */
    public function verifyOtp($country_code, $recipient, $otp);

    /**
     * return twilio balance
     */
    public function getBalance();

    /**
     * return the used balance
     */
    public function getUsedBalance();
    /**
     * return the sending message
     */

    public function sendMessage($country_code, $recipient, $message);
}
