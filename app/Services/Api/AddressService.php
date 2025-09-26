<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use app;

class AddressService
{
    public function index()
    {
        $user = Auth::guard('user')->user();

        return $user->addresses()
            ->userAddress()
            ->orderByDesc('is_default')
            ->orderByDesc('created_at')
            ->paginate(config('app.pagination_api'));
    }

    public function create($request)
    {
        $user = Auth::guard('user')->user();
        $is_default = $user->addresses()->userAddress()->count() == 0 ? 1 : 0;

        $address = $user->addresses()->create([
            'type'        => $request->type,
            'address_name' => $request->address_name ?? null,
            'postal_code' => $request->postal_code ?? null,
            'address'     => $request->address,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'state'       => $request->state ?? null,
            'city'        => $request->city ?? null,
            'country'     => $request->country ?? null,
            'is_default'  => $is_default,
        ]);

        return $address;
    }

    public function update($request)
    {
        $user = Auth::guard('user')->user();

        $address = $user->addresses()->userAddress()->where('id', $request->address_id)->first();
        Gate::authorize('update', $address);

        $address->update([
            'type'        => $request->type,
            'address_name' => $request->address_name ?? null,
            'postal_code' => $request->postal_code ?? null,
            'address'     => $request->address,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'state'       => $request->state ?? null,
            'city'        => $request->city ?? null,
            'country'     => $request->country ?? null,
        ]);

        return $address;
    }

    public function default($request)
    {
        $user = Auth::guard('user')->user();

        $address = $user->addresses()->userAddress()->where('id', $request->id)->first();
        Gate::authorize('update', $address);
        $user->addresses()->where('id', '!=', $request->id)->update(['is_default' => 0]);
        $this->setDefault($address);

        return $address;
    }

    public function delete($request)
    {
        $user = Auth::guard('user')->user();

        $address = $user->addresses()->userAddress()->where('id', $request->id)->first();
        Gate::authorize('delete', $address);
        $wasDefault = $address->is_default;
        $address->delete();
        if ($wasDefault) {
            $lastAddress = $user->addresses()->latest()->first();
            if ($lastAddress) {
                $this->setDefault($lastAddress);
            }
        }
    }

    public function setDefault($address)
    {
        $address->is_default = 1;
        $address->save();
    }
}
