<?php

namespace App\Livewire\Admin\Banner;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\Banner;
use App\Traits\WithPerPage;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Title('Banner Management')]
class Index extends BaseComponent
{
    use WithPagination, WithPerPage;

    protected function searchableFields(): array
    {
        return [
            'banners.id',
            'banners.name',
            'banners.url',
        ];
    }

    protected function sortableMap(): array
    {
        return [
            'url' => 'banners.url',
            'name' => 'banners.name',
            'created_at' => 'banners.created_at'
        ];
    }

    public function deleteItem($id)
    {
        Banner::findOrFail($id)->delete();
        $this->dispatch('notify', 'Banner deleted successfully');
    }

    public function toggleStatus($id)
    {
        $banner = Banner::find($id);
        $banner->update(['status' => !$banner->status->value]);
    }

    public function render()
    {
        $banners = Banner::query();
        $banners = $this->applySearch($banners);
        $banners = $this->applySorting($banners);
        $banners = $banners->paginate($this->perPage);

        return view('livewire.admin.banner.index', compact('banners'));
    }
}
