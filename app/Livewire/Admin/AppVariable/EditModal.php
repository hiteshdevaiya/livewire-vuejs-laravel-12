<?php

namespace App\Livewire\Admin\AppVariable;

use Livewire\Component;
use App\Models\AppVariable;

class EditModal extends Component
{
    public $showModal = false;
    public $appVariableId;
    public $title;
    public $value;
    public $description;

    protected $rules = [
        'title' => 'required|string|max:25',
        'value' => 'required|string|max:255',
        'description' => 'nullable|string|max:255',
    ];

    public function openModal($id)
    {
        $this->appVariableId = $id;
        $appVariable = AppVariable::findOrFail($this->appVariableId);
        $this->title = $appVariable->title;
        $this->value = $appVariable->value;
        $this->description = $appVariable->description;
        $this->resetErrorBag();
        $this->showModal = true;
        $this->dispatch('open-popup');
    }

    public function save()
    {
        $this->validate();

        $appVariable = AppVariable::findOrFail($this->appVariableId);
        $appVariable->title = $this->title;
        $appVariable->value = $this->value;
        $appVariable->description = $this->description;
        $appVariable->save();
        $this->showModal = false;
        $this->dispatch('app-variable-updated');

        $this->dispatch('notify', payload: [
            'type' => 'success',
            'message' => 'App variable updated successfully',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.app-variable.edit-modal');
    }
}
