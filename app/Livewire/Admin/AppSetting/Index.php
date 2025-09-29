<?php

namespace App\Livewire\Admin\AppSetting;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Repositories\AppSettingRepository;
use App\Traits\WithPerPage;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Title('App Management')]
class Index extends BaseComponent
{
    use WithPagination, WithPerPage;

    protected AppSettingRepository $appSettingRepository;

    public function boot(AppSettingRepository $appSettingRepository)
    {
        $this->appSettingRepository = $appSettingRepository;
    }

    protected function searchableFields(): array
    {
        return [
            'app_settings.app_label',
        ];
    }

    protected function sortableMap(): array
    {
        return [
            'app_label' => 'app_settings.app_label'
        ];
    }

    #[On('app-setting-updated')]
    public function refreshAppSettings()
    {
    }

    public function render()
    {
        $app_settings = $this->appSettingRepository->getQuery();
        $app_settings = $this->applySearch($app_settings);
        $app_settings = $this->applySorting($app_settings);
        $app_settings = $app_settings->paginate($this->perPage);

        return view('livewire.admin.app-setting.index', compact('app_settings'));
    }
}
