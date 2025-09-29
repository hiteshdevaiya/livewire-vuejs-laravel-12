<?php

namespace App\Livewire\Admin\User;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Traits\WithPerPage;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Title('User Management')]
class Index extends BaseComponent
{
    use WithPagination, WithPerPage;

    protected UserRepository $userRepository;

    public function boot(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    protected function searchableFields(): array
    {
        return [
            'users.id',
            'users.custom_id',
            'users.name',
            'users.phone',
        ];
    }

    protected function sortableMap(): array
    {
        return [
            'id' => 'users.id',
            'name' => 'users.name',
            'phone' => 'users.phone',
            'created_at' => 'users.created_at',
        ];
    }

    public function deleteItem($id)
    {
        $user = $this->userRepository->getOneById($id);
        $user->deleteNotification();
        $user->delete();

        $this->dispatch('notify', payload: [
            'type' => 'success',
            'message' => 'User deleted successfully',
        ]);
    }

    public function toggleStatus($id)
    {
        $user = $this->userRepository->getOneById($id);
        $newStatus = !$user->status->value;
        $user->update(['status' => $newStatus]);

        if (!$newStatus) {
            $user->inactiveNotification();
        }
    }

    public function render()
    {
        $users = $this->userRepository->getQuery();
        $users = $this->applySearch($users);
        $users = $this->applySorting($users);
        $users = $users->paginate($this->perPage);

        return view('livewire.admin.user.index', compact('users'));
    }
}
