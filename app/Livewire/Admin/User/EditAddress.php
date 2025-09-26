<?php

namespace App\Livewire\Admin\User;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\Address;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;

#[Title('User | Edit Address')]
class EditAddress extends BaseComponent
{
    public Address $address;

    #[Rule('required')]
    public $type;

    #[Rule('required')]
    public $address_line;

    #[Rule('required_if:type,other')]
    public $other_address_name;

    public $latitude, $longitude, $postal_code, $city, $state, $country;

    public function mount()
    {
        $this->type = $this->address->type;
        $this->address_line = $this->address->address;
        $this->other_address_name = $this->address->address_name;
        $this->latitude = $this->address->latitude;
        $this->longitude = $this->address->longitude;
        $this->postal_code = $this->address->postal_code;
        $this->city = $this->address->city;
        $this->state = $this->address->state;
        $this->country = $this->address->country;
    }

    public function update()
    {
        $this->validate();

        $this->address->update([
            'type' => $this->type,
            'address' => $this->address_line,
            'address_name' => $this->type === 'other' ? $this->other_address_name : null,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'postal_code' => $this->postal_code,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
        ]);

        session()->flash('success', 'Address updated successfully');

        $this->redirectRoute('admin.user.show',[
                'user' => $this->address->addressable_id,
                't' => 'my-address',
            ], navigate: true);
        }

    public function render()
    {
        $types = collect(Address::TYPES)->map(function ($label, $value) {
            return ['value' => $value, 'label' => $label];
        })->values()->toArray();

        return view('livewire.admin.user.edit-address', compact('types'));
    }
}
