<?php

namespace App\Livewire\Admin\AppVariable;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\AppVariable;
use App\Traits\WithPerPage;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

#[Title('App Variable Management')]
class Index extends BaseComponent
{
    use WithPagination, WithPerPage;

    protected function searchableFields(): array
    {
        return [
            'app_variables.id',
            'app_variables.title',
            'app_variables.value',
        ];
    }

    protected function sortableMap(): array
    {
        return [
            'id' => 'app_variables.id',
            'title' => 'app_variables.title',
            'updated_at' => 'app_variables.updated_at'
        ];
    }

    #[On('app-variable-updated')]
    public function refreshAppVariables()
    {
    }

    public function render()
    {
        $app_variables = AppVariable::query();
        $app_variables = $this->applySearch($app_variables);
        $app_variables = $this->applySorting($app_variables);
        $app_variables = $app_variables->paginate($this->perPage);

        return view('livewire.admin.app-variable.index', compact('app_variables'));
    }
}
