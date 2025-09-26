<?php

namespace App\Services\Api;

use App\Enums\PaymentRequestStatus;
use App\Enums\ProductEventType;
use App\Enums\Status;
use App\Events\ProductEventLogged;
use App\Models\PaymentRequest;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRequestRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PaymentRequestService
{
    protected $user;

    public function __construct(private PaymentRequestRepository $paymentRequestRepository, private OrderRepository $orderRepository)
    {
        $this->user = Auth::guard('user')->user();
    }

    public function index()
    {
        return $this->paymentRequestRepository->getQuery()->where(['user_id' => $this->user->id])->paginate(config('app.pagination_api'));
    }

    public function create($request)
    {
        $order = $this->orderRepository->getOneByIdWith(
            ['product'],
            ['product' => function($q) { $q->where('status', Status::ACTIVE->value); }],
            [],
            $request['order_id']
        );
        $bank = $this->user->bank;

        if (!$bank) {
            throw ValidationException::withMessages([__('messages.api.money_request.bank_required')]);
        }

        // Gate::authorize('create', $order);

        $create_request = PaymentRequest::create([
            'user_id'     => $this->user->id,
            'order_id'    => $order->id,
            'amount'      => $order->total,
            'payout_type'        => 'manual'
        ]);

        $newBank = $bank->replicate();
        $newBank->money_request_id = $create_request->id;
        $newBank->save();

        ProductEventLogged::dispatch(
            $order->product_id,
            $this->user->id,
            ProductEventType::ASK_FOR_MONEY->value
        );

        return $create_request->fresh();
    }

    public function release($id){
        $money_req = $this->paymentRequestRepository->getOneByIdWith(['bankAccount'], [], [], $id);
        $bank_account = $money_req->bankAccount;

        if (!$bank_account || !$this->transferToBank($money_req)) {
            return [
                'status' => false,
                'message' => 'Bank transfer failed'
            ];
        }

        $money_req->status = PaymentRequestStatus::APPROVED->value;
        $money_req->save();

        return $money_req;
    }

    public function reject($id){
        $money_req = $this->paymentRequestRepository->getOneByIdWith([], [], [], $id);
        $money_req->status = PaymentRequestStatus::REJECTED->value;
        $money_req->save();

        return $money_req;
    }

    private function transferToBank($money_req): bool
    {
        return true;
    }
}
