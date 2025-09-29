<?php

namespace App\Livewire\Admin\AppSetting;

use App\Repositories\AppSettingRepository;
use Livewire\Component;

class EditModal extends Component
{
    public $showModal = false;
    public $appSettingId;
    public $app_label;
    public $app_version;
    public $force_updates;
    public $maintenance_mode;

    protected AppSettingRepository $appSettingRepository;

    public function boot(AppSettingRepository $appSettingRepository)
    {
        $this->appSettingRepository = $appSettingRepository;
    }

    protected $rules = [
        'app_label' => 'required|string|max:25',
        'app_version' => 'required|string|max:10',
        'force_updates' => 'required|boolean',
        'maintenance_mode' => 'required|boolean',
    ];

    public function openModal($id)
    {
        $this->appSettingId = $id;
        $appSetting = $this->appSettingRepository->getOneById($this->appSettingId);
        $this->app_label = $appSetting->app_label;
        $this->app_version = $appSetting->app_version;
        $this->force_updates = (bool) $appSetting->force_updates;
        $this->maintenance_mode = (bool) $appSetting->maintenance_mode;
        $this->resetErrorBag();
        $this->showModal = true;
        $this->dispatch('open-popup');
    }

    public function save()
    {
        $this->validate();

        $appSetting = $this->appSettingRepository->getOneById($this->appSettingId);
        $appSetting->app_label = $this->app_label;
        $appSetting->app_version = $this->app_version;
        $appSetting->force_updates = $this->force_updates == "true" ? 1 : 0;
        $appSetting->maintenance_mode = $this->maintenance_mode == "true" ? 1 : 0;
        $appSetting->save();
        $this->showModal = false;
        $this->dispatch('app-setting-updated');

        $this->dispatch('notify', payload: [
            'type' => 'success',
            'message' => 'App setting updated successfully',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.app-setting.edit-modal');
    }
}
