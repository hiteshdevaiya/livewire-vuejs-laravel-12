<?php

namespace App\Services\Api;

use App\Enums\InvoiceType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Enums\SupportFeesType;
use App\Models\PaymentHistory;
use App\Models\Vat;
use App\Repositories\InvoiceTemplateRepository;
use App\Repositories\OrderRepository;
use App\Services\Api\EdfpayService;
use Illuminate\Support\Facades\Auth;

class OrderInvoiceService
{
    private $invoiceTemplateRepository;
    private $orderRepository;
    private $edfpayService;
    private $invoice;
    private $vat;

    public function __construct(InvoiceTemplateRepository $invoiceTemplateRepository, OrderRepository $orderRepository, EdfpayService $edfpayService)
    {
        $this->invoiceTemplateRepository = $invoiceTemplateRepository;
        $this->invoice = $this->invoiceTemplateRepository->getFirstWhere([
            'is_default' => 1,
            'type' => InvoiceType::ORDER->value
        ]);
        $this->vat = Vat::first()->value;
        $this->orderRepository = $orderRepository;
        $this->edfpayService = $edfpayService;
    }

    public function getDefault()
    {
        return $this->invoice;
    }

    public function getSupportFee($value = null)
    {
        $invoice = $this->invoice;

        if (!$invoice || $value == null) {
            return number_format(0, 2, '.', '');
        }

        $support_fee_value = $invoice->support_fee_value ?? 0;

        if ($invoice->support_fee_type->value === SupportFeesType::PERCENTAGE->value) {
            $support_fee_value = ($value * $support_fee_value) / 100;
        }

        return number_format($support_fee_value, 2, '.', '');
    }

    public function getTaxFee($value = null)
    {
        if ($this->vat == null || $value == null) {
            return number_format(0, 2, '.', '');
        }

        $vat = ($value * $this->vat) / 100;

        return number_format($vat, 2, '.', '');
    }

    public function paymentLink($orderId)
    {
        $order = $this->orderRepository->getOneByIdWith([
                'product' => function($q) {
                    $q->withTrashed();
                },
                'user' => function($q) {
                    $q->withTrashed();
                },
                'address'
            ], [], [], $orderId);

        $payment_history = PaymentHistory::create([
            'user_id' => $order->buyer->id,
            'reference_type' => get_class($order),
            'reference_id' => $order->id,
            'amount' => $order->total,
            'type' => 'debit',
            'status' => PaymentStatus::PENDING->value,
            'payment_gateway' => PaymentGateway::EDFPAY->value
        ]);

        $payload = [
            'order_id' => $payment_history->custom_id,
            'order_amount' => $order->total,
            'order_currency' => config('constant.currency_code'),
            'order_description' => $order->product->name,
            'req_token' => 'N',
            'payer_first_name' => $order->buyer->name,
            'payer_last_name' => 'C2C',
            'payer_address' => $order->address->address,
            'payer_country' => 'SA',
            'payer_city' => $order->address->city,
            'payer_zip' => $order->address->postal_code,
            'payer_email' => 'c2c@yahoo.com',
            'payer_phone' => $order->buyer->country_code . $order->buyer->phone,
        ];

        return $this->edfpayService->initiate($payload);
    }
}
