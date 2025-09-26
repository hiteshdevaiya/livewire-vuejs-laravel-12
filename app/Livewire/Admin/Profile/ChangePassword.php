<?php

namespace App\Livewire\Admin\Profile;

use App\Livewire\Admin\Layout\BaseComponent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePassword extends BaseComponent
{
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    protected $rules = [
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
        'new_password_confirmation' => 'required',
    ];

    public function change()
    {
        $this->validate(
            $this->rules,
            [
                'new_password.min' => 'Password must be at least 8 characters.',
                'new_password.confirmed' => 'New password and confirm new password must be same.',
                'new_password_confirmation.required' => 'Please enter confirm new password.',
            ]
        );

        $admin = Auth::guard('admin')->user();

        if (!Hash::check($this->current_password, $admin->password)) {
            $this->addError('current_password', 'Current password is incorrect.');
            return;
        }

        if (Hash::check($this->new_password, $admin->password)) {
            $this->addError('new_password', 'New password must be different from the current password.');
            return;
        }

        $admin->update([
            'password' => bcrypt($this->new_password),
        ]);

        session()->flash('success', 'Password changed successfully.');
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        $this->redirectRoute('admin.profile', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.profile.change-password');
    }
}
