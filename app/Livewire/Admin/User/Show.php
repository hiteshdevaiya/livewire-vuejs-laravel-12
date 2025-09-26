<?php

namespace App\Livewire\Admin\User;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\User;
use Livewire\Attributes\Title;

#[Title('View User')]
class Show extends BaseComponent
{
    public User $user;

    public function deleteItem($id)
    {
        $user = User::findOrFail($id);
        $user->deleteNotification();
        $user->delete();

        session()->flash('success', 'User deleted successfully');
        $this->redirectRoute('admin.user.index', navigate: true);
    }

    public function deleteAddress($id)
    {
        $this->user->addresses()->findOrFail($id)->delete();

        session()->flash('success', 'Address deleted successfully');

        $this->redirectRoute('admin.user.show',[
                'user' => $this->user->id,
                't' => 'my-address',
            ], navigate: true);
    }

    public function render()
    {
        $user = $this->user->with(['addresses']);

        return view('livewire.admin.user.show', compact('user'));
    }
}
