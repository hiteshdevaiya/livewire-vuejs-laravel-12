<?php

namespace App\Livewire\Admin\User;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\User;
use App\Rules\MaxImageSize;
use App\Rules\NormalizeSpaces;
use App\Rules\ValidImageExtension;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Edit User')]
class Edit extends BaseComponent
{
    use WithFileUploads;

    public User $user;

    public $name;
    public $mobile;
    public $profile_picture;
    public $profile_preview;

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
            'profile_picture' => ['nullable', 'image', new MaxImageSize(), new ValidImageExtension()],
        ];
    }

    protected function messages()
    {
        return [
            'name.regex' => 'Only alphabetic characters should be allowed.'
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
        $this->name = $this->user->name;
        $this->mobile = $this->user->phone;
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

        $user = $this->user;

        if ($this->profile_picture instanceof TemporaryUploadedFile) {
            $user->clearMediaCollection('user/profile-picture')
                ->addMedia($this->profile_picture->getRealPath())
                ->usingFileName($this->profile_picture->getClientOriginalName())
                ->toMediaCollection('user/profile-picture');
        }

        $user->name = $this->name;
        $user->phone = $this->mobile;
        $user->save();

        session()->flash('success', 'User updated successfully.');
        $this->redirectRoute('admin.user.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.user.edit');
    }
}
