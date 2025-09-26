<?php

namespace App\Livewire\Admin\AppMenu;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\AppMenuLink;
use App\Traits\WithPerPage;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Title('App Menu Management')]
class Index extends BaseComponent
{
    use WithPagination, WithPerPage;

    protected function searchableFields(): array
    {
        return [
            'app_menu_links.id',
            'app_menu_links.title',
            'app_menu_links.type',
        ];
    }

    protected function sortableMap(): array
    {
        return [
            'id' => 'app_menu_links.id',
            'title' => 'app_menu_links.title',
            'type' => 'app_menu_links.type',
            'updated_at' => 'app_menu_links.updated_at',
        ];
    }

    public function render()
    {
        $app_menus = AppMenuLink::query();
        $app_menus = $this->applySearch($app_menus);
        $app_menus = $this->applySorting($app_menus);
        $app_menus = $app_menus->paginate($this->perPage);

        return view('livewire.admin.app-menu.index', compact('app_menus'));
    }
}
