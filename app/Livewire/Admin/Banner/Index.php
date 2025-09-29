<?php

namespace App\Livewire\Admin\Banner;

use App\Models\Banner;
use App\Traits\WithPerPage;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Repositories\BannerRepository;
use App\Livewire\Admin\Layout\BaseComponent;

#[Title('Banner Management')]
class Index extends BaseComponent
{
    use WithPagination, WithPerPage;

    protected BannerRepository $bannerRepository;

    public function boot(BannerRepository $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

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
        $banner = $this->bannerRepository->getOneById($id);
        $banner->delete();
        $this->dispatch('notify', 'Banner deleted successfully');
    }

    public function toggleStatus($id)
    {
        $banner = $this->bannerRepository->getOneById($id);
        $banner->update(['status' => !$banner->status->value]);
    }

    public function render()
    {
        $banners = $this->bannerRepository->getQuery();
        $banners = $this->applySearch($banners);
        $banners = $this->applySorting($banners);
        $banners = $banners->paginate($this->perPage);

        return view('livewire.admin.banner.index', compact('banners'));
    }
}
