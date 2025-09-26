<?php

namespace App\Livewire\Admin\Profile;

use App\Livewire\Admin\Layout\BaseComponent;
use Illuminate\Support\Facades\Auth;

class Profile extends BaseComponent
{
    public $name;
    public $email;
    public $profile_picture;

    public function mount()
    {
        $admin = Auth::guard('admin')->user();
        $this->name = $admin->name;
        $this->email = $admin->email;
        $this->profile_picture = $admin->profile_picture;
    }

    public function render()
    {
        return view('livewire.admin.profile.profile');
    }
}
