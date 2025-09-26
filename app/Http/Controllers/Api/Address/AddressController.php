<?php

namespace App\Http\Controllers\Api\Address;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Address\DefaultAddressRequest;
use App\Http\Requests\Api\Address\DeleteAddressRequest;
use App\Http\Requests\Api\Address\StoreAddressRequest;
use App\Http\Requests\Api\Address\UpdateAddressRequest;
use App\Http\Resources\Api\Address\AddressResource;
use App\Services\Api\AddressService;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function __construct(protected AddressService $addressService) {}

    public function index()
    {
        $addresses = $this->addressService->index();

        return AddressResource::collection($addresses)
                    ->additional(['status' => true, 'message' => __('messages.api.address.address_list')]);
    }

    public function store(StoreAddressRequest $request)
    {
        $address = $this->addressService->create($request);

        return (new AddressResource($address))
                    ->additional(['status' => true, 'message' => __('messages.api.address.address_created')]);
    }

    public function update(UpdateAddressRequest $request)
    {
        $address = $this->addressService->update($request);

        return (new AddressResource($address))
                    ->additional(['status' => true, 'message' => __('messages.api.address.address_updated')]);
    }

    public function default(DefaultAddressRequest $request)
    {
        $address = $this->addressService->default($request);

        return (new AddressResource($address))
                    ->additional(['status' => true, 'message' => __('messages.api.address.default_set')]);
    }

    public function delete(DeleteAddressRequest $request)
    {
        $this->addressService->delete($request);

        return response()->json([
            'status' => true,
            'message' => __('messages.api.address.address_deleted'),
        ]);
    }
}
