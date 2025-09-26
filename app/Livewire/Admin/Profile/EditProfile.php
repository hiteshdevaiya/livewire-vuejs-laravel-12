<?php

namespace App\Livewire\Admin\Profile;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Rules\MaxImageSize;
use App\Rules\NormalizeSpaces;
use App\Rules\StrictEmail;
use App\Rules\ValidImageExtension;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class EditProfile extends BaseComponent
{
    use WithFileUploads;

    public $name;
    public $email;
    public $profile_picture;
    public $profile_preview;
    public $user;

    protected function rules()
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                function ($attribute, $value, $fail) {
                    $cleanValue = NormalizeSpaces::sanitize($value);

                    if (strlen($cleanValue) < 2) {
                        $fail('Please enter minimum 2 characters in full name');
                    }

                    if (!preg_match('/^[A-Za-z\s]+$/', $cleanValue)) {
                        $fail('Only alphabetic characters should be allowed');
                    }

                    $this->name = $cleanValue;
                }
            ],
            'email' => ['required', 'email', new StrictEmail, 'max:255'],
            'profile_picture' => ['nullable', 'image', new MaxImageSize(), new ValidImageExtension()],
        ];
    }

    public function validationAttributes()
    {
        return [
            'name' => 'full name',
        ];
    }

    public function mount()
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->profile_preview = $this->user->profile_picture;
    }

    public function updatedProfilePicture()
    {
        try {
            $this->validateOnly('profile_picture');

            if ($this->profile_picture instanceof TemporaryUploadedFile) {
                $this->profile_preview = $this->profile_picture->temporaryUrl();
            }
        } catch (ValidationException $e) {
            $this->profile_preview = $this->user->profile_picture;
            $this->reset('profile_picture');
            $this->addError('profile_picture', $e->validator->errors()->first('profile_picture'));
        }
    }

    public function updateProfile()
    {
        $this->validate();

        $admin = Auth::guard('admin')->user();

        if ($this->profile_picture instanceof TemporaryUploadedFile) {
            $admin->clearMediaCollection('admin/profile-picture')
                ->addMedia($this->profile_picture->getRealPath())
                ->usingFileName($this->profile_picture->getClientOriginalName())
                ->toMediaCollection('admin/profile-picture');
        }

        // Update user details
        $admin->name = $this->name;
        $admin->email = $this->email;
        $admin->save();

        session()->flash('success', 'Profile updated successfully.');
        return $this->redirect(route('admin.profile'), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.profile.edit-profile');
    }
}
