<?php

namespace App\Services\Api;

use App\Enums\DealStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Jobs\OrderJob;
use App\Models\Order;
use App\Models\PaymentHistory;
use App\Models\User;
use App\Services\Api\InvoiceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class EdfpayService
{
    private string $baseUrl;
    private string $merchantKey;
    private string $password;
    private string $webHookUrl;
    private $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->baseUrl = config('services.edfpay.api_hostname');
        $this->merchantKey = config('services.edfpay.merchant_key');
        $this->password = config('services.edfpay.password');
        $this->webHookUrl = route('edfpay.webhook');
        $this->invoiceService = $invoiceService;
    }

    protected function headers(): array
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        ];
    }

    public function initiate(array $payload)
    {
        // route('successorfail')
        // route('edfpay.3ds.webhook')
        $fix_payload = [
            'action' => 'SALE',
            'edfa_merchant_id' => $this->merchantKey,
            'payer_ip' => config('app.env') == 'local' ? '8.8.8.8' : $_SERVER['REMOTE_ADDR'],
            'term_url_3ds' => config('app.env') == 'local' ? route('edfpay.3ds.webhook') : route('edfpay.3ds.webhook'),
            'callback_url'      => config('app.env') == 'local' ? "https://48b29919257e.ngrok-free.app/api/edfpay/webhook" : route('edfpay.webhook'),
            // 'notification_url'  => config('app.env') == 'local' ? "https://48b29919257e.ngrok-free.app/api/edfpay/webhook" : route('edfpay.webhook'),
            // 'webhook_url'  => config('app.env') == 'local' ? "https://48b29919257e.ngrok-free.app/api/edfpay/webhook" : route('edfpay.webhook'),
            'auth' => 'N',
            'recurring_init' => 'N',
            // 'timestamp' => time(),
        ];

        $payload = array_merge($fix_payload, $payload);

        $hash = $this->generateEdFAPayHash(
            $payload['order_id'],
            $payload['order_amount'],
            $payload['order_currency'],
            $payload['order_description'],
            $this->password
        );

        $payload['hash'] = $hash;

        try {
            $response = Http::asMultipart()
                ->withHeaders([
                    'Accept' => 'application/json',
                ])
                ->post("{$this->baseUrl}/payment/initiate", $payload);

            $data = $response->json();

            if (isset($data['result']) && $data['result'] == "ERROR") {
                Log::error('Edfpay order initiate response error:', ['data' => $data]);
                throw ValidationException::withMessages([__('messages.common.edfpay.transaction_failed_message')]);
            }

            return $data['redirect_url'] ?? null;
        } catch (Throwable $e) {
            Log::error('Edfpay order initiate error:', ['data' => $data]);
            throw ValidationException::withMessages([__('messages.common.edfpay.transaction_failed_message')]);
        }
    }

    public function webhook($request)
    {
        Log::info('Edfpay webhook headers:', $request->headers->all());

        // Log the raw request body (exact JSON or payload sent)
        Log::info('Edfpay webhook raw content:', [$request->getContent()]);

        // Log all parsed input data (query + post data)
        $data = $request->all();
        Log::info('Edfpay webhook parsed data:', ['data' => $data]);

        // $status = $data['result'] == "SUCCESS" ? true : false;

        // $paymentId = $data['order_id'];
        // $payment_history = PaymentHistory::where('custom_id', $paymentId)->firstOrFail();
        // $payment_history->status = $status ? PaymentStatus::SUCCESS->value : PaymentStatus::FAILED->value;
        // $payment_history->transaction_id = $data['transaction_id'];
        // $payment_history->webhook_response = $data;
        // $payment_history->save();

        // if($status){
        //     if($payment_history->reference_type == Order::class){

        //         $order = $payment_history->reference;
        //         $order->load(['seller', 'buyer', 'deal', 'address', 'payment']);
        //         $order->status = OrderStatus::PAID->value;
        //         $order->save();

        //         $order->deal->status = DealStatus::PAID->value;
        //         $order->deal->save();

        //         OrderJob::dispatch($order, 'paid');
        //         $this->invoiceService->createOrder($order->id);

        //     }elseif($payment_history->reference_type == User::class){

        //         $user = $payment_history->user;
        //         $user->nafath_payment = '1';
        //         $user->save();

        //         $this->invoiceService->createIDVerifyOrder($user->id);
        //     }
        // }
    }

    public function generateEdFAPayHash($orderId, $amount, $currency, $description, $merchantPassword)
    {
        $concatenated = $orderId . $amount . $currency . $description . $merchantPassword;
        $uppercased = strtoupper($concatenated);
        $md5 = md5($uppercased);
        $sha1 = sha1($md5);

        return $sha1;
    }
}
